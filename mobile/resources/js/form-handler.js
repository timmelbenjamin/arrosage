document.addEventListener('DOMContentLoaded', () => {
    initImageHandler();
});


function initImageHandler() {
    const imgInput = document.getElementById('imageInput');
    const fileName = document.getElementById('fileName');
    const currentImg = document.getElementById('currentImage');

    if (imgInput && fileName) {
        imgInput.addEventListener('change', () => {
            if (imgInput.files.length) {
                fileName.innerText = "Fichier : " + imgInput.files[0].name;
                fileName.classList.remove('hidden');
                
                if (currentImg) {
                    currentImg.style.opacity = "0.1";
                }
            }
        });
    }
}


window.setupMapRedirect = function(buttonId, targetUrl, type) {
    const btn = document.getElementById(buttonId);
    
    if (!btn) return;

    btn.addEventListener('click', (e) => {
        e.preventDefault();
        
        const params = new URLSearchParams();

        if (type === 'zone') {
            const name = document.getElementById('nameInput')?.value;
            const position = document.querySelector('input[name="position"]')?.value;

            if (name) params.append('name', name);
            if (position) params.append('position', position);
        } 
        
        else if (type === 'sous-zone') {
            const fields = {
                'nomInput': 'nom',
                'typeInput': 'type_espace',
                'surfaceInput': 'surface',
                'seuilBasInput': 'seuil_bas',
                'seuilHautInput': 'seuil_haut'
            };

            for (const [id, paramName] of Object.entries(fields)) {
                const element = document.getElementById(id);
                if (element && element.value) {
                    params.append(paramName, element.value);
                }
            }
            
            if (targetUrl.includes('edit_mode')) {
                params.append('edit_mode', 'true');
            }
        }

        const separator = targetUrl.includes('?') ? '&' : '?';
        window.location.href = targetUrl + separator + params.toString();
    });
};