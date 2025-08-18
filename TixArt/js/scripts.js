document.getElementById('registerForm').addEventListener('submit', async (event) => {
    event.preventDefault();

    const response = grecaptcha.getResponse();
    if (!response) {
        alert('Por favor, completa el reCAPTCHA.');
        return;
    }

    const formData = new FormData(event.target);
    const data = {
        name: formData.get('name'),
        email: formData.get('email'),
        captcha: response
    };

    try {
        const res = await fetch('/register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        if (res.ok) {
            window.location.href = '/home';
        } else {
            alert('Error al registrarse');
        }
    } catch (error) {
        console.error('Error en la solicitud:', error);
        alert('Hubo un problema al intentar registrarse. Por favor, inténtalo de nuevo.');
    }
});

document.addEventListener("click", (event) => {
    if (event.target.id === "toggleForm") {
        event.preventDefault();
        document.getElementById("registerForm").classList.toggle("d-none");
    }
});

function explorarPeliculas() {
    window.location.href = 'peliculas.php';
}

function descubrirEventos() {
    window.location.href = 'eventos.php';
}