<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Models\BilanHydrique;
use App\Models\SousZone;

class CalculBilan extends Command
{
    protected $signature = 'app:calcul-bilan';
    protected $description = 'Calcul du bilan avec priorité aux données réelles de la table capteurs';

    public function handle()
    {
        $this->info("Initialisation du calcul hybride (Capteurs + Météo)...");

        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $meteoJ = DB::table('meteo_previsions')->whereDate('timestamp', $today)->first();
        $meteoJ1 = DB::table('meteo_previsions')->whereDate('timestamp', $tomorrow)->first();

        if (!$meteoJ) {
            $this->error("Données météo introuvables pour aujourd'hui.");
            return Command::FAILURE;
        }

        $sousZones = SousZone::with('stations')->get();

        foreach ($sousZones as $zone) {
            foreach ($zone->stations as $station) {

                $ruMax = (float) ($station->RU_mm);

                // --- RÉCUPÉRATION DU STOCK VIA LA TABLE CAPTEURS ---
                // On cherche la dernière donnée envoyée par le capteur de cette zone
                $donneeCapteur = DB::table('capteurs')
                    ->where('id_sous_zone', $zone->id)
                    ->orderBy('time', 'desc')
                    ->first();

                if ($donneeCapteur && isset($donneeCapteur->hum)) {
                    $stockDepart = ($donneeCapteur->hum / 100) * $ruMax;
                    $this->info("Zone {$zone->id} : Utilisation humidité capteur ({$donneeCapteur->hum}%).");
                } else {
                    // Secours : calcul théorique via le dernier bilan enregistré
                    $dernierBilan = BilanHydrique::where('stations_id', $station->id)
                        ->where('timestamp', '<', $today)
                        ->orderBy('timestamp', 'desc')
                        ->first();
                    $stockDepart = $dernierBilan ? (float) $dernierBilan->stock_mm : $ruMax;
                    $this->warn("Zone {$zone->id} : Capteur injoignable, passage en mode théorique.");
                }

                // --- ALGORITHME DE DÉCISION (Identique au Python) ---
                $kc = (float) ($zone->kc_class);
                $etc = (float) $meteoJ->et0 * $kc;

                // Pluie efficace si proba >= 60%
                $pluieEff = (($meteoJ->proba_pluie ?? 0) >= 60) ? (min($meteoJ->pluie_mm, 10) * 0.8) : 0;

                // Calcul du stock final prévu ce soir
                $stockFin = max(0, min($ruMax, $stockDepart - $etc + $pluieEff));
                $ratio = ($ruMax > 0) ? ($stockFin / $ruMax) : 0;

                // Décision
                $decision = "pas_arrosage";
                $volume = 0;

                if ($meteoJ->pluie_mm >= 5 && ($meteoJ->proba_pluie) >= 60) {
                    $decision = "reporté";
                } elseif ($ratio < (float)($zone->seuil_bas)) {
                    $decision = "arrosage";
                    $besoin = ((float)($zone->seuil_haut) * $ruMax) - $stockFin;

                    // Anticipation pluie lendemain
                    if (($meteoJ1->pluie_mm ?? 0) >= 3 && ($meteoJ1->proba_pluie ?? 0) >= 60) {
                        $besoin = max(0, $besoin - (min($meteoJ1->pluie_mm, 10) * 0.8));
                    }

                    $volume = ($besoin * (float)($zone->surface_m2 ?? 1)) / max((float)($zone->uniformite ?? 0.9), 0.5);
                }

                // --- SAUVEGARDE ---
                try {
                    BilanHydrique::updateOrCreate(
                        ['sous_zones_id' => $zone->id, 'stations_id' => $station->id, 'timestamp' => $today->format('Y-m-d H:i:s')],
                        [
                            'etc_mm'       => round($etc, 2),
                            'pluie_eff_mm' => round($pluieEff, 2),
                            'stock_mm'     => round($stockFin, 2),
                            'decision'     => $decision,
                            'volume'       => round($volume, 2),
                            'updated_at'   => now(),
                        ]
                    );
                } catch (\Exception $e) {
                    $this->error("Erreur volume sur station {$station->id} : " . $volume);
                }
            }
        }
        $this->info("Bilan terminé.");
        return Command::SUCCESS;
    }
}
