/**
 * Script de lògica d'interfície per a la pantalla de Login
 * Projecte Vallparadís
 */

// S'executa quan el document DOM inicial ha estat completament carregat i analitzat.
document.addEventListener('DOMContentLoaded', () => {
    // Referències als elements del DOM utilitzats en la pantalla de login
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');
    const loginForm = document.getElementById('loginForm');

    // Funcionalitat per mostrar o ocultar la contrasenya visualment
    if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
        // Afegeix un esdeveniment per gestionar el clic sobre el botó de contrasenya
        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            
            // Alternar el tipus del camp d'entrada entre 'password' i 'text' per veure o amagar el text
            passwordInput.type = isPassword ? 'text' : 'password';
            
            // Actualitzar la icona de Material Symbols corresponent a l'estat actual
            togglePasswordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
            
            // Proporcionar feedback visual en interactuar (focalitzant l'input)
            passwordInput.focus();
        });
    }

    // Intercepció de l'inici de sessió per gestionar-ho posteriorment via AJAX
    if (loginForm) {
        // Esdeveniment encarregat d'interceptar l'enviament del formulari principal
        loginForm.addEventListener('submit', (e) => {
            // Prevé el comportament per defecte d'enviament d'HTML (evita la recàrrega de pàgina)
            e.preventDefault();
            
            // Aquí aniria la lògica AJAX jQuery segons els requisits tècnics.
            // Exemple d'estructura:
            /*
            const username = document.getElementById('username').value;
            const password = passwordInput.value;
            const remember = document.getElementById('remember-me').checked;

            $.ajax({
                url: '/api/login', // Ruta del backend Laravel
                method: 'POST',
                data: JSON.stringify({ username, password, remember }),
                contentType: 'application/json',
                success: function(response) {
                    console.log("Inici de sessió reeixit", response);
                    window.location.href = '/dashboard';
                },
                error: function(err) {
                    console.error("Error a l'inici de sessió", err);
                    alert("Credencials incorrectes");
                }
            });
            */
            
            // Registra a la consola l'intent de login pendent d'integració real
            console.log("Formulari de login enviat. Esperant integració de backend.");
            // Alerta temporal per evitar l'enviament de veritat tot donant feedback a l'usuari
            alert("Sessió iniciada simulada (Backend pendent connectivitat).");
        });
    }
});
