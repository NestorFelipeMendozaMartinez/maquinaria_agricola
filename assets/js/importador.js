// Configuración de importación
class ImportadorApp {
    constructor() {
        this.inicializarEventos();
    }

    inicializarEventos() {
        // Formulario maquinaria
        document.getElementById('formImportarMaquinaria').addEventListener('submit', (e) => {
            e.preventDefault();
            this.procesarImportacion('maquinaria');
        });

        // Formulario combustible
        document.getElementById('formImportarCombustible').addEventListener('submit', (e) => {
            e.preventDefault();
            this.procesarImportacion('combustible');
        });
    }

    async procesarImportacion(tipo) {
        const formId = `formImportar${this.capitalize(tipo)}`;
        const progresoId = `progreso${this.capitalize(tipo)}`;
        const resultadosId = `resultados${this.capitalize(tipo)}`;

        const form = document.getElementById(formId);
        const progreso = document.getElementById(progresoId);
        const resultados = document.getElementById(resultadosId);

        const formData = new FormData(form);
        formData.append('tipo', tipo);

        // Mostrar progreso
        progreso.style.display = 'block';
        resultados.innerHTML = '';

        try {
            const response = await fetch('procesar_importacion.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            this.mostrarResultados(data, resultados, tipo);

        } catch (error) {
            this.mostrarError(`Error de conexión: ${error.message}`, resultados);
        } finally {
            progreso.style.display = 'none';
        }
    }

    mostrarResultados(data, contenedor, tipo) {
        if (data.error) {
            this.mostrarError(data.error, contenedor);
            return;
        }

        let html = `
            <div class="alert alert-success">
                <h5><i class="fas fa-check-circle"></i> Importación Completada</h5>
                <p><strong>Registros procesados:</strong> ${data.procesados}</p>
                <p><strong>Exitosos:</strong> ${data.exitosos || data.procesados}</p>
                <p><strong>Con errores:</strong> ${data.errores ? data.errores.length : 0}</p>
            </div>
        `;

        if (data.errores && data.errores.length > 0) {
            html += `
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle"></i> Errores encontrados:</h6>
                    <div style="max-height: 200px; overflow-y: auto;">
                        <ul class="mb-0">
                            ${data.errores.map(error => `<li class="small">${error}</li>`).join('')}
                        </ul>
                    </div>
                </div>
            `;
        }

        // Botones de acción
        html += `
            <div class="mt-3">
                <button class="btn btn-sm btn-outline-primary" onclick="this.closest('.tab-pane').querySelector('form').reset()">
                    <i class="fas fa-redo"></i> Nuevo Importe
                </button>
                <a href="../${tipo}/listar.php" class="btn btn-sm btn-outline-success">
                    <i class="fas fa-list"></i> Ver ${this.capitalize(tipo)}
                </a>
            </div>
        `;

        contenedor.innerHTML = html;
    }

    mostrarError(mensaje, contenedor) {
        contenedor.innerHTML = `
            <div class="alert alert-danger">
                <h5><i class="fas fa-times-circle"></i> Error</h5>
                <p>${mensaje}</p>
            </div>
        `;
    }

    capitalize(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
}

// Inicializar cuando cargue la página
document.addEventListener('DOMContentLoaded', () => {
    new ImportadorApp();
});