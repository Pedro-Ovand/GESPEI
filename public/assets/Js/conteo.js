document.addEventListener('DOMContentLoaded', function() {
    // 1. Obtener todos los contenedores de control de cantidad
    const controls = document.querySelectorAll('.quantity-control');

    controls.forEach(control => {
        const minusBtn = control.querySelector('.minus-btn');
        const plusBtn = control.querySelector('.plus-btn');
        const input = control.querySelector('.quantity-input');

        minusBtn.addEventListener('click', () => {
            let currentValue = parseInt(input.value);
            let minValue = parseInt(input.min) || 1; // Asume mínimo 1
            
            // Resta si no es el valor mínimo
            if (currentValue > minValue) {
                input.value = currentValue - 1;
            }
        });

        plusBtn.addEventListener('click', () => {
            let currentValue = parseInt(input.value);
            
            // Suma
            input.value = currentValue + 1;
        });
        
        // Opcional: Validar que el usuario no introduzca letras en el input
        input.addEventListener('input', function() {
            if (this.value === '' || parseInt(this.value) < 1) {
                this.value = 1; 
            }
        });
    });
});