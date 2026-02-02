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
        $this->info("🚀 Démarrage du calcul (Priorité : MÉTÉO > SOL)");

        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        // 1. Météo
        $meteoJ = DB::table('meteo_previsions')->whereDate('timestamp', $today)->first();
        $meteoJ1 = DB::table('meteo_previsions')->whereDate('timestamp', $tomorrow)->first();

        if (!$meteoJ) {
            $this->error("❌ Pas de météo.");
            return Command::FAILURE;
        }

        $sousZones = SousZone::with('stations')->get();

        foreach ($sousZones as $zone) {
            
            // Préparation Météo Zone
            $kcMap = ["peu" => 0.6, "moyen" => 0.85, "beaucoup" => 1.05];
            $kc = $kcMap[$zone->kc_class] ?? (float) $zone->kc_class;
            if ($kc == 0) $kc = 1.0;

            $et0 = (float) $meteoJ->et0;
            $etc = $et0 * $kc;
            
            // Données Pluie
            $pluieJ = (float) ($meteoJ->pluie_mm ?? 0);
            $probaJ = (float) ($meteoJ->proba_pluie ?? 0);
            
            // Pluie efficace pour le calcul du stock (on la compte quand même pour le suivi)
            $pluieEff = ($probaJ >= 60) ? (min($pluieJ, 10) * 0.8) : 0;

            foreach ($zone->stations as $station) {
                $this->line("📍 Station {$station->nom} (ID: {$station->id})");
                $ruMax = (float) $station->RU_mm;

                // --- A. RÉCUPÉRATION CAPTEUR LIÉ ---
                $donneeCapteur = null;
                if (!empty($station->id_capteur)) {
                    $donneeCapteur = DB::table('capteurs')
                        ->where('id', $station->id_capteur)
                        ->orderBy('time', 'desc')
                        ->first();
                }

                $isCapteurValid = $donneeCapteur && Carbon::parse($donneeCapteur->time)->diffInHours(now()) < 24;

                // Calcul Stock Départ
                if ($isCapteurValid && isset($donneeCapteur->hum)) {
                    $stockDepart = ($donneeCapteur->hum / 100) * $ruMax;
                    $this->info("   → Capteur Lié : {$donneeCapteur->hum}%");
                } else {
                    $dernierBilan = BilanHydrique::where('stations_id', $station->id)
                        ->where('timestamp', '<', $today)
                        ->orderBy('timestamp', 'desc')
                        ->first();
                    $stockDepart = $dernierBilan ? (float) $dernierBilan->stock_mm : $ruMax;
                    $this->warn("   → Mode théorique (Pas de capteur lié/valide)");
                }

                // --- B. CALCUL DU STOCK DU SOL ---
                $stockFin = max(0, min($ruMax, $stockDepart - $etc + $pluieEff));
                $ratio = ($ruMax > 0) ? ($stockFin / $ruMax) : 0;

                // --- C. DÉCISION (ORDRE MÉTÉO D'ABORD) ---
                $decision = "pas arrosage";
                $volume = 0;

                $seuilBas = (float) $zone->seuil_bas / 100;
                $seuilHaut = (float) $zone->seuil_haut / 100;

                // 1. PRIORITÉ ABSOLUE : EST-CE QU'IL VA PLEUVOIR ?
                if ($pluieJ >= 5 && $probaJ >= 60) {
                    // S'il pleut beaucoup aujourd'hui, on ne discute même pas : on reporte.
                    // Même si le sol est sec, la pluie va s'en charger.
                    $decision = "reporter";
                    $this->info("   🌧️ PLUIE FORTE PRÉVUE ($pluieJ mm) -> REPORTER (Prioritaire)");
                }
                // 2. SINON : EST-CE QUE LE SOL EST SEC ?
                elseif ($ratio < $seuilBas) {
                    $decision = "arrosage";
                    $this->info("   🌵 Sol Sec (" . round($ratio*100) . "%) -> ARROSER");
                    
                    // Calcul du besoin
                    $besoinMm = ($seuilHaut * $ruMax) - $stockFin;

                    // Anticipation pluie demain (pour réduire le volume)
                    $pluieDemain = (float) ($meteoJ1->pluie_mm ?? 0);
                    $probaDemain = (float) ($meteoJ1->proba_pluie ?? 0);
                    
                    if ($pluieDemain >= 3 && $probaDemain >= 60) {
                         $apportDemain = min($pluieDemain, 10) * 0.8;
                         $besoinMm = max(0, $besoinMm - $apportDemain);
                         $this->line("      (Volume réduit car pluie demain)");
                    }

                    if ($besoinMm > 0) {
                        $uniformite = max((float) ($station->uniformite ?? 0.9), 0.5);
                        $volume = ($besoinMm * (float) $zone->surface_m2) / $uniformite;
                    } else {
                        $decision = "reporter"; // La pluie de demain suffira
                    }
                }
                // 3. SINON : TOUT VA BIEN
                else {
                    $decision = "pas arrosage";
                }

                // --- SAUVEGARDE ---
                BilanHydrique::updateOrCreate(
                    ['sous_zones_id' => $zone->id, 'stations_id' => $station->id, 'timestamp' => $today->format('Y-m-d H:i:s')],
                    [
                        'etc_mm' => round($etc, 2),
                        'pluie_eff_mm' => round($pluieEff, 2),
                        'stock_mm' => round($stockFin, 2),
                        'decision' => $decision,
                        'volume' => round($volume, 2),
                        'updated_at' => now(),
                    ]
                );
            }
        }
        return Command::SUCCESS;
    }
}