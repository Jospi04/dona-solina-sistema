// Interactividad para Doña Solina
document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Calculadora de Total en tiempo real (Módulo Pedidos)
    const selectProducto = document.querySelector('select[name="id_producto"]');
    const inputCantidad = document.querySelector('input[name="cantidad"]');
    const totalDisplay = document.querySelector('small[style*="color: #666"]');

    if (selectProducto && inputCantidad) {
        const calcularTotal = () => {
            const selectedOption = selectProducto.options[selectProducto.selectedIndex];
            const text = selectedOption.text;
            
            // Extraer precio usando Regex del texto: "Producto (Precio: S/ 25.00 - Stock: 50)"
            const match = text.match(/Precio: S\/ ([\d.]+)/);
            if (match && match[1]) {
                const precio = parseFloat(match[1]);
                const cantidad = parseInt(inputCantidad.value) || 0;
                const total = (precio * cantidad).toFixed(2);
                totalDisplay.innerHTML = `<strong style="color: #27ae60; font-size: 1.1rem;">Total estimado: S/ ${total}</strong>`;
            } else {
                totalDisplay.innerText = 'El total se calculará automáticamente al guardar.';
            }
        };

        selectProducto.addEventListener('change', calcularTotal);
        inputCantidad.addEventListener('input', calcularTotal);
    }

    // 2. Buscador Universal para Tablas
    const searchInput = document.querySelector('.table-search');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(value) ? '' : 'none';
            });
        });
    }

    // 3. Efecto de desvanecimiento para las alertas
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 1s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 1000);
        }, 4000);
    });
});
