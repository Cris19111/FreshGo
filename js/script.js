/**
 * FreshGo Market — JavaScript
 * Proyecto 2 — DS7 — UTP 2026
 * Manejo del carrito, validación de formularios y consumo del Web Service REST.
 */

// ===== Auto-ocultar alertas flash después de 5 segundos =====
document.addEventListener('DOMContentLoaded', function() {
    const flashAlerts = document.querySelectorAll('#flash-alert');
    flashAlerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // Validación de formulario de registro
    const registroForm = document.getElementById('registroForm');
    if (registroForm) {
        registroForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmar = document.getElementById('confirmar_password').value;

            if (password !== confirmar) {
                e.preventDefault();
                showAlert('Las contraseñas no coinciden.', 'danger');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                showAlert('La contraseña debe tener al menos 6 caracteres.', 'danger');
                return false;
            }
        });
    }

    // Validación de formulario de contacto
    const contactoForm = document.getElementById('contactoForm');
    if (contactoForm) {
        contactoForm.addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const email = document.getElementById('email').value.trim();
            const mensaje = document.getElementById('mensaje').value.trim();

            if (nombre.length < 2) {
                e.preventDefault();
                showAlert('El nombre debe tener al menos 2 caracteres.', 'danger');
                return false;
            }

            if (!isValidEmail(email)) {
                e.preventDefault();
                showAlert('Ingrese un correo electrónico válido.', 'danger');
                return false;
            }

            if (mensaje.length < 10) {
                e.preventDefault();
                showAlert('El mensaje debe tener al menos 10 caracteres.', 'danger');
                return false;
            }
        });
    }
});

/**
 * Validar formato de email
 */
function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Mostrar alerta dinámica
 */
function showAlert(message, type) {
    // Eliminar alertas anteriores
    const existingAlerts = document.querySelectorAll('.js-alert');
    existingAlerts.forEach(a => a.remove());

    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show m-3 js-alert`;
    alertDiv.setAttribute('role', 'alert');
    alertDiv.innerHTML = `
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Insertar después de la barra de navegación
    const nav = document.querySelector('nav');
    if (nav) {
        nav.parentNode.insertBefore(alertDiv, nav.nextSibling);
    } else {
        document.body.prepend(alertDiv);
    }

    // Auto-cerrar después de 5 segundos
    setTimeout(function() {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(alertDiv);
        bsAlert.close();
    }, 5000);
}

/**
 * ===== Consumo del Web Service REST =====
 * Función para cargar productos desde la API REST.
 * Se puede llamar desde cualquier página para cargar datos dinámicamente.
 */
async function cargarProductosAPI(categoriaId = null) {
    try {
        let url = 'index.php?page=api&action=productos';
        if (categoriaId) {
            url += '&categoria_id=' + categoriaId;
        }

        const response = await fetch(url);
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }

        const data = await response.json();
        
        if (data.status === 'success') {
            console.log('Productos cargados desde API REST:', data.count);
            return data.data;
        } else {
            console.error('Error del API:', data.message);
            return [];
        }
    } catch (error) {
        console.error('Error al consumir Web Service:', error);
        return [];
    }
}

/**
 * Cargar categorías desde la API REST
 */
async function cargarCategoriasAPI() {
    try {
        const response = await fetch('index.php?page=api&action=categorias');
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }

        const data = await response.json();
        
        if (data.status === 'success') {
            console.log('Categorías cargadas desde API REST:', data.count);
            return data.data;
        } else {
            console.error('Error del API:', data.message);
            return [];
        }
    } catch (error) {
        console.error('Error al consumir Web Service:', error);
        return [];
    }
}