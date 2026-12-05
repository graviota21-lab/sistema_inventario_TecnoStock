// public/js/validaciones.js
// Validación en el navegador. El servidor (PHP) siempre vuelve a validar.
(function () {
    'use strict';

    function mensajeDe(campo) {
        var v = campo.validity;
        if (v.customError) { return campo.validationMessage; }
        if (v.valueMissing) { return 'Este campo es obligatorio.'; }
        if (v.typeMismatch) { return 'Ingrese un correo válido.'; }
        if (v.badInput) { return 'Ingrese un número válido.'; }
        if (v.tooShort) { return 'Debe tener al menos ' + campo.minLength + ' caracteres.'; }
        if (v.tooLong) { return 'No puede superar los ' + campo.maxLength + ' caracteres.'; }
        if (v.rangeUnderflow) { return 'El valor mínimo permitido es ' + campo.min + '.'; }
        if (v.rangeOverflow) { return 'El valor máximo permitido es ' + campo.max + '.'; }
        if (v.stepMismatch) {
            return campo.step === '1' ? 'Ingrese un número entero.' : 'Use como máximo dos decimales.';
        }
        if (v.patternMismatch) {
            return campo.getAttribute('data-mensaje') || 'El formato no es válido.';
        }
        return 'Valor no válido.';
    }

    // Campos que se validan (se omiten ocultos, botones y deshabilitados)
    function campos(form) {
        return Array.prototype.filter.call(form.elements, function (c) {
            return ['INPUT', 'SELECT', 'TEXTAREA'].indexOf(c.tagName) !== -1
                && c.type !== 'hidden' && c.type !== 'submit'
                && c.type !== 'button' && !c.disabled;
        });
    }

    // Cada campo tiene un <div class="invalid-feedback"> para su mensaje
    function feedbackDe(campo) {
        var feedback = campo.nextElementSibling;
        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            campo.insertAdjacentElement('afterend', feedback);
        }
        return feedback;
    }

    function validarCampo(campo, recortar) {
        if (recortar && (campo.type === 'text' || campo.tagName === 'TEXTAREA')) {
            campo.value = campo.value.trim();
        }
        var feedback = feedbackDe(campo);

        // Campo opcional vacío: sin marca
        if (campo.value === '' && !campo.required) {
            campo.classList.remove('is-valid', 'is-invalid');
            feedback.textContent = '';
            return true;
        }
        if (campo.checkValidity()) {
            campo.classList.remove('is-invalid');
            campo.classList.add('is-valid');
            feedback.textContent = '';
            return true;
        }
        campo.classList.remove('is-valid');
        campo.classList.add('is-invalid');
        feedback.textContent = mensajeDe(campo);
        return false;
    }

    // Regla de negocio RN-04 en el navegador: una salida no puede superar el stock
    function reglaSalidaStock(form) {
        var producto = form.querySelector('#producto_id');
        var tipo = form.querySelector('#tipo');
        var cantidad = form.querySelector('#cantidad');
        if (!producto || !tipo || !cantidad) { return; }

        cantidad.setCustomValidity('');
        var opcion = producto.options[producto.selectedIndex];
        var stock = opcion ? parseInt(opcion.getAttribute('data-stock'), 10) : NaN;
        var pedido = parseInt(cantidad.value, 10);

        if (tipo.value === 'SALIDA' && !isNaN(stock) && !isNaN(pedido) && pedido > stock) {
            cantidad.setCustomValidity('Stock insuficiente. Disponible: ' + stock + '.');
        }
    }

    function configurar(form) {
        // Desactiva los globos nativos: mostramos nuestros mensajes
        form.setAttribute('novalidate', '');
        var tieneRegla = form.querySelector('option[data-stock]') !== null;

        function revisarRegla() {
            if (tieneRegla) { reglaSalidaStock(form); }
        }

        // Validación mientras se escribe, solo en campos ya marcados
        ['input', 'change'].forEach(function (evento) {
            form.addEventListener(evento, function (e) {
                revisarRegla();
                var esCambio = evento === 'change';
                campos(form).forEach(function (campo) {
                    var marcado = campo.classList.contains('is-valid')
                        || campo.classList.contains('is-invalid');
                    if (marcado || (esCambio && campo === e.target)) {
                        validarCampo(campo, esCambio && campo === e.target);
                    }
                });
            });
        });

        form.addEventListener('submit', function (evento) {
            revisarRegla();
            var primero = null;
            campos(form).forEach(function (campo) {
                if (!validarCampo(campo, true) && primero === null) { primero = campo; }
            });
            if (primero !== null) {
                evento.preventDefault();
                primero.focus();
                return;
            }
            // Evita enviar dos veces con un doble clic
            var boton = form.querySelector('button[type="submit"]');
            if (boton) {
                setTimeout(function () { boton.disabled = true; }, 0);
            }
        });
    }

    // Si el usuario vuelve con el botón "atrás", el botón debe estar activo
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-validar] button[type="submit"]')
            .forEach(function (boton) { boton.disabled = false; });
    });

    document.querySelectorAll('form[data-validar]').forEach(configurar);
})();