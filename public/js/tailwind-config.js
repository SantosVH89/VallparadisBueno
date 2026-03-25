/**
 * Configuració de Tailwind CSS
 * Defineix la paleta de colors i les fonts corporatives
 */
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "primary": "#f27121",
                "primary-pastel": "#fff7ed",
                "primary-light": "#ffedd5",
                "background-light": "#ffffff",
                "background-dark": "#1a1a1a",
            },
            fontFamily: {
                "display": ["Outfit", "Inter", "sans-serif"],
                "body": ["Inter", "sans-serif"]
            },
            boxShadow: {
                "premium": "0 20px 25px -5px rgba(242, 113, 33, 0.1), 0 10px 10px -5px rgba(242, 113, 33, 0.04)"
            }
        },
    },
}
