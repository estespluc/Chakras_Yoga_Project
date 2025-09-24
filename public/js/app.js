"use strict";




document.addEventListener("DOMContentLoaded", () => {
 
//PLANES Y RUTINAS del USUARIO EN PERFIL
  let lastPlanRadio = null;

  // Función para mostrar u ocultar el contenedor correspondiente cuando se selecciona o deselecciona un radio button
  // PLANES: click en el radio para toggle
  document.querySelectorAll(".plan-radio").forEach(radio => {
    radio.addEventListener("click", () => {
      const planId = radio.value;
      const target = document.getElementById("plan_" + planId);

      if (lastPlanRadio === radio) {
        // Si es el mismo que ya estaba, deseleccionamos y ocultamos
        radio.checked = false;
        target.style.display = "none";
        lastPlanRadio = null;
        // también ocultar todas las rutinas
        document.querySelectorAll(".container-routine").forEach(r => r.style.display = "none");
      } else {
        // Nuevo plan: ocultar todos y mostrar éste
        document.querySelectorAll(".plan-container").forEach(el => el.style.display = "none");
        document.querySelectorAll(".container-routine").forEach(r => r.style.display = "none");
        radio.checked = true;
        target.style.display = "flex";
        lastPlanRadio = radio;
      }
    });
  });

// RUTINAS: mismo toggle dentro del plan visible
  let lastRoutineRadio = null;

    document.querySelectorAll(".routine-radio").forEach(radio => {
    radio.addEventListener("click", () => {
      const routineId = radio.value;
      const visiblePlan = document.querySelector('.plan-container[style*="display: flex"]');
      if (!visiblePlan) return;
      const target = visiblePlan.querySelector("#routine_" + routineId);

      if (lastRoutineRadio === radio) {
        // deselect
        radio.checked = false;
        target.style.display = "none";
        lastRoutineRadio = null;
      } else {
        // select new
        visiblePlan.querySelectorAll(".container-routine").forEach(el => el.style.display = "none");
        radio.checked = true;
        target.style.display = "flex";
        target.classList.add("flex-column");
        lastRoutineRadio = radio;
      }
    });
  });



//MODO OSCURO - CLARO
  //Cargar el modo oscuro-claro guardado
    const temaGuardado = localStorage.getItem("theme") || "light";
      if (temaGuardado === "dark") {
        temaOscuro();
      } else {
        temaClaro();
      }

  //NAV-HEADER CON SOMBREADO
  window.addEventListener('scroll', function() {
    const nav = document.getElementById('mainHeader');
    if (window.scrollY > 10) {
      nav.classList.add('header-shadow');
    } else {
      nav.classList.remove('header-shadow');
    }
  });

  

//VALIDACION FORMULARIOS "CREACIÓN-EDICIÓN USUARIOS"
    
    //Seleccionamos todos los formularios a los que aplicar la validación (contienen data-validar='usuario' )
    const formularios = document.querySelectorAll("form[data-validar='usuario']");

     // Aplica validación a todos los formularios de usuario (crear y editar)
        //formularios.forEach(form => {
        //    if (!form.dataset.validacionAplicada) {
        //        form.addEventListener("submit", (e) => {
        //            if (!validarFormularioUsuario(form)) {
        //                e.preventDefault();
        //            }
        //        });
        //        form.dataset.validacionAplicada = "true";
        //    }
        //});

    //Restablecer valores en formularios con errores.
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', () => {
                const form = modal.querySelector('form[data-validar="usuario"]');
                if (form) {
                    resetearFormularioUsuario(form);
                }
            });
        });

    
  //Mensaje error temporal
  const flash = document.getElementById('flash-message');

    if (flash) {
        const success = flash.dataset.success;
        const error = flash.dataset.error;

        if (success) {
            mostrarAlerta(success, 'success');
        }

        if (error) {
            mostrarAlerta(error, 'danger');
        }
    }      

//ENCUESTA USUARIO - GUARDAR
const surveySubmitButton = document.getElementById('survey-submit');

if (surveySubmitButton) {
    surveySubmitButton.addEventListener('click', function (e) {
    
    //Lanzamos un mensaje de confirmación de guardar ENCUESTA realizada o no (SweetAlert)
      e.preventDefault(); // Evitamos el submit directo

      //Cargamos el archivo con las traducciones para JavaScript
      const t = window.translations;

      //Alerta para guardar cambios o no
      Swal.fire({
            title: '',
            html: `
                <div class="mb-2">
                    <i class="bi bi-question-circle-fill text-warning" style="font-size: 3rem;"></i>
                </div>
                <h5><strong>${t.save_survey_tittle}</strong></h5>
                <p>${t.survey_text}</p>
            `,
            showCancelButton: true,
            confirmButtonText: t.confirm_save,
            cancelButtonText: t.cancel_send,
            customClass: {
                confirmButton: 'btn btn-warning m-2',
                cancelButton: 'btn btn-outline-secondary m-2'
            },
            buttonsStyling: false
      }).then((result) => {
          const form = document.getElementById('survey-form');
          const saveInput = document.getElementById('save-survey');

          if (result.isConfirmed) {
              saveInput.value = 1; // Guardar
          } else {
              saveInput.value = 0; // NO guardar
          }

          form.submit(); 
      });

});
}

//ENCUESTA USUARIO - ACTUALIZAR
const surveyUpdateSubmitButton = document.getElementById('survey-update-submit');

if (surveyUpdateSubmitButton) {
    surveyUpdateSubmitButton.addEventListener('click', function (e) {
        const form = document.getElementById('survey-update-form');
        e.preventDefault(); // Prevenimos el envío por defecto

        // Eliminamos errores anteriores
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        // Eliminamos mensajes de error anteriores
        const previousError = document.getElementById('survey-error-message');
        if (previousError) previousError.remove();

        // Inputs requeridos que no están seleccionados
        const unanswered = [...form.querySelectorAll('input[required]')].filter(input => {
            const name = input.name;
            return !form.querySelector(`input[name="${name}"]:checked`);
        });

        // Marcamos los inputs con error
        unanswered.forEach(input => {
            // Marcamos todos los radios del mismo grupo
            const radios = form.querySelectorAll(`input[name="${input.name}"]`);
            radios.forEach(radio => radio.classList.add('is-invalid'));
        });

        if (unanswered.length > 0) {
            //Muestra mensaje error personalizado
            const warning = document.createElement('p');
            warning.id = 'survey-error-message';
            warning.className = 'text-danger ';
            warning.textContent = translations['survey_error_required'];

            // Insertar justo debajo del subtítulo
            const container = document.querySelector('#titulo_edit_survey');
            container.appendChild(warning);

            return; // No enviar
        }

        // Enviar si todo está válido
        //Cargamos el archivo con las traducciones para JavaScript
        const t = window.translations;
        //Alerta para guardar cambios o no
        Swal.fire({
            title: '',
            html: `
                <div class="mb-2">
                    <i class="bi bi-question-circle-fill text-warning" style="font-size: 3rem;"></i>
                </div>
                <h5><strong>${t.save_survey_tittle}</strong></h5>
                <p>${t.survey_text}</p>
            `,
            showCancelButton: true,
            confirmButtonText: t.confirm_save,
            cancelButtonText: t.cancel_send,
            customClass: {
                confirmButton: 'btn btn-warning m-2',
                cancelButton: 'btn btn-outline-secondary m-2'
            },
                buttonsStyling: false
        }).then((result) => {
            const form = document.getElementById('survey-update-form');
            const saveInput = document.getElementById('save-update-survey');
        
            if (result.isConfirmed) {
                saveInput.value = 1; // Guardar
            } else {
                saveInput.value = 0; // NO guardar
            }
          
            form.submit(); 
        });


        
    });
}

//ENCUESTA USUARIO - EDITAR PERFIL - EDITAR ENCUESTA
if (document.getElementById('survey-readonly-editable-form')) {
        cambiarEncuestaAEditable();
    }


//USUARIO - PERFIL- CONFIRMACIÓN BORRAR PLAN

const deleteForms = document.querySelectorAll('.delete-plan-form, .delete-user-form');

    deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); // Prevenir envío inmediato

            Swal.fire({
                title: '',
                html: `
                    <div class="mb-2">
                        <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h5><strong>${window.translations.confirm_delete_user || '¿Estás seguro?'}</strong></h5>
                    <p>${window.translations.confirm_delete_text || 'Esta acción no se puede deshacer.'}</p>
                `,
                showCancelButton: true,
                confirmButtonText: window.translations.yes_delete || 'Sí, borrar',
                cancelButtonText: window.translations.cancel || 'Cancelar',
                customClass: {
                    confirmButton: 'btn btn-warning m-2',
                    cancelButton: 'btn btn-outline-secondary m-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });


//MODAL con Spinning de Boostrap al imprimir PDF.
  
document.querySelectorAll('.generate-pdf-btn').forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const url = this.href;
            const modalElement = document.getElementById('pdfLoadingModal');

            if (!modalElement) {
                window.location.href = url;
                return;
            }

            const modal = new bootstrap.Modal(modalElement);
            modal.show(); // Muestra el modal

            // Cierra el modal después de 11 segundos
            setTimeout(() => {
                modal.hide();
            }, 11000);

            // Redirige después de 0.5 segundos
            setTimeout(() => {
                window.location.href = url;
            }, 500);
        });
    });
    
    

//ACTUALIZAR campo "Completed" en PLAN
document.querySelectorAll('.completed-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function () {
            const planId = this.dataset.planId;
            const isChecked = this.checked;

            Swal.fire({
                title: '', // Título vacío para que no duplique contenido
                html: `
                    <div class="mb-2">
                        <i class="bi bi-question-circle-fill text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h5><strong>${window.translations.confirm_completed_title || "Confirm action"}</strong></h5>
                    <p>${window.translations.confirm_completed_text || "¿Quieres actualizar el estado de este plan?"}</p>
                `,
                showCancelButton: true,
                confirmButtonText: window.translations.yes_save || "Sí, guardar",
                cancelButtonText: window.translations.cancel || "Cancelar",
                customClass: {
                    confirmButton: 'btn btn-warning m-2',
                    cancelButton: 'btn btn-outline-secondary m-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/plans/${planId}/completado`, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error();
                    })
                    .catch(() => {
                        Swal.fire("Error", "No se pudo actualizar", "error");
                        checkbox.checked = !isChecked;
                    });
                } else {
                    checkbox.checked = !isChecked;
                }
            });
        });
    });




//ADMINISTRADOR

//Función para que en la tabla de edición de usuarios (en accordeon) deje accordeón abierto si usa paginación

const hash = window.location.hash;

    // Abre el acordeón correspondiente si hay un hash como #collapseUsers, #collapsePlans, etc.
    if (hash && document.querySelector(hash)) {
        const target = document.querySelector(hash);
        new bootstrap.Collapse(target, {
            toggle: true
        });

        // Scroll al acordeón para que no quede oculto al hacer paginación
        setTimeout(() => {
            target.scrollIntoView({ behavior: 'smooth' });
        }, 300);
    }


//TOAST generales de LARAVEL con BOOTSTRAP.
// Seleccionar todos los elementos con la clase 'toast'
    var toastElList = [].slice.call(document.querySelectorAll('.toast'))

    // Mapear cada elemento a una nueva instancia de Bootstrap Toast
    var toastList = toastElList.map(function (toastEl) {
        return new bootstrap.Toast(toastEl, {
            // Opcional: Configura opciones como el retraso para el auto-ocultado
             autohide: false,
            // delay: 5000 // 5 segundos
        })
    })

    // Mostrar cada toast
    toastList.forEach(toast => toast.show())


//TOOLTIP - MOSTRAR MENSAJE EN CHAKRAS
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl)
})



//MENU HAMBURGUESA.. 
  // Cerrar menú hamburguesa si se hace clic fuera
const navbarCollapse = document.getElementById('mainNavbarMobile');
const navbarToggler = document.querySelector('.navbar-toggler');

if (navbarCollapse && navbarToggler) {
  ['click', 'touchstart'].forEach(eventType => {
    document.addEventListener(eventType, function (event) {
      if (window.innerWidth >= 1200) return; // Actúa en móvil

      const isClickInsideNavbar = navbarCollapse.contains(event.target);
      const isClickOnToggler = navbarToggler.contains(event.target);

      if (navbarCollapse.classList.contains('show') && !isClickInsideNavbar && !isClickOnToggler) {
        const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
        if (bsCollapse) {
          bsCollapse.hide();
        }
      }
    });
  });
}













});


  //----------FUNCIONES--------------------

  //Función para cambiar de modo OSCURO/CLARO (dark/light)
  const temaOscuro=()=>{
    document.querySelector("body").setAttribute("data-bs-theme","dark");
    document.querySelector("#dl-icon").setAttribute("class","bi bi-sun-fill");
    // Mantener los elementos con clase light_mode en modo claro
    document.querySelectorAll(".light_mode").forEach(el => {
      el.setAttribute("data-bs-theme", "light");
    });
    // Guardar preferencia
    localStorage.setItem("theme", "dark");
  }
  const temaClaro=()=>{
    document.querySelector("body").setAttribute("data-bs-theme","light");
    document.querySelector("#dl-icon").setAttribute("class","bi bi-moon-fill");
    // Guardar preferencia
    localStorage.setItem("theme", "light");
  }
  const cambiarTema=()=>{
    document.querySelector("body").getAttribute("data-bs-theme")==="light"?
    temaOscuro(): temaClaro();
  }


  //FUNCIONES DE FORMULARIOS DIAS DE PRÁCTICA DE YOGA 
function updateDays(value) {
    document.getElementById("daysInput").value = value;
}


function toggleDaysSelection(show) {
    var daysContainer = document.getElementById("daysContainer");

    // Mostrar opciones de días solo si "Select numbers of days per week" está marcado
    if (show) {
        daysContainer.style.display = "flex";
    } else {
        daysContainer.style.display = "none";
        updateDays(7); // Si vuelve a "Dayly", establece 7 días
    }

}

// Función para mostrar u ocultar el contenedor correspondiente cuando se selecciona o deselecciona un radio button
function toggleContainer(id) {
        const containerToToggle = document.getElementById('container_plan_' + id);

        // Comprobamos si el contenedor está visible
        if (containerToToggle.style.display === 'block') {
          // Si el contenedor está visible, lo ocultamos
          containerToToggle.style.display = 'none';
        } else {
          // Si el contenedor está oculto, mostramos todos los contenedores y luego mostramos el contenedor correspondiente
          const containers = document.querySelectorAll('.container-plan');
          containers.forEach(function(container) {
            container.style.display = 'none';  // Ocultamos todos los contenedores
          });
        
          // Mostramos el contenedor correspondiente
          containerToToggle.style.display = 'block';
        }
      }
 
      
//VALIDACION FORMULARIOS
//Validar Formulario
function validarFormularioUsuario(form) {
  console.log("Form recibido:", form);
  console.log("Username encontrado:", form.querySelector('[name="username"]').value);


    let valido = true;

    //Seleccionamos los inputs y los almacenamos.
    const inputs = {
        username: form.querySelector('[name="username"]'),
        name: form.querySelector('[name="name"]'),
        surname: form.querySelector('[name="surname"]'),
        email: form.querySelector('[name="email"]'),
        role: form.querySelector('[name="role"]'),
        password: form.querySelector('[name="password"]'),
        password_confirmation: form.querySelector('[name="password_confirmation"]'),
    };

    // Limpiamos estados previos
    for (let key in inputs) {
      if (inputs[key]) {
          inputs[key].classList.remove('is-invalid');
        } 
    }
    //Validación USERNAME
      //Expresión regular en la que debe letras a-z minús y may, ñ, vocales acentuadas y el espacio en blanco 
      let expresionUsername=/^[a-zá-úñ\s]*$/i; //modificar i, ignora mayúsculas 

      //Comprobación si no está vacío y cumple la expresión regular
      if(inputs.username!=null && inputs.username.value.trim()!==""){ //No está vacío

          if(expresionUsername.test(inputs.username.value.trim())){
              valido=true; //Cumple expresión
          }else{
            //Si no cumple.
            mostrarError(inputs.username, "El nombre de usuario debe contener sólo letras y/o espacios en blanco.");
            valido = false;
          }
      }else{
            //Si está vacío.
            mostrarError(inputs.username, "El nombre de usuario es obligatorio.");
            valido = false;  
      }

      //Validación NAME
      //Expresión regular en la que debe letras a-z minús y may, ñ, vocales acentuadas y el espacio en blanco 
      let expresionName=/^[a-zá-úñ\s]*$/i; //modificar i, ignora mayúsculas 

      //Comprobación si no está vacío y cumple la expresión regular
      if(inputs.name!=null && inputs.name.value.trim()!==""){ //No está vacío

          if(expresionName.test(inputs.name.value.trim())){
              valido=true; //Cumple expresión
          }else{
            //Si no cumple.
            mostrarError(inputs.name, "El nombre debe contener sólo letras y/o espacios en blanco.");
            valido = false;
          }
      }else{
            //Si está vacío.
            mostrarError(inputs.name, "El nombre es obligatorio.");
            valido = false;  
      }

      //Validación SURNAME
      //Expresión regular en la que debe letras a-z minús y may, ñ, vocales acentuadas y el espacio en blanco 
      let expresionSurname=/^[a-zá-úñ\s]*$/i; //modificar i, ignora mayúsculas 

      //Comprobación si no está vacío y cumple la expresión regular
      if(inputs.surname!=null && inputs.username.value.trim()!==""){ //No está vacío

          if(expresionSurname.test(inputs.surname.value.trim())){
              valido=true; //Cumple expresión
          }else{
            //Si no cumple.
            mostrarError(inputs.surname, "El campo apellidos debe contener sólo letras y/o espacios en blanco.");
            valido = false;
          }
      }else{
            //Si está vacío.
            mostrarError(inputs.surname, "El campo apellidos es obligatorio.");
            valido = false;  
      }


      //Validación EMAIL
      //Expresión regular para el email 
      let expresionEmail=/^[^\s@]+@[^\s@]+\.[^\s@]+$/; 

      //Comprobación si no está vacío y cumple la expresión regular
      if(inputs.email!=null && inputs.email.value.trim()!==""){ //No está vacío

          if(expresionEmail.test(inputs.email.value.trim())){
              valido=true; //Cumple expresión
          }else{
            //Si no cumple.
            mostrarError(inputs.email, "El email no es válido.");
            valido = false;
          }
      }else{
            //Si está vacío.
            mostrarError(inputs.email, "El email es obligatorio.");
            valido = false;  
      }

      //Validación CONTRASEÑA
      //Tenemos una función para validar la contraseña según los criterios de Breeze.

      //const erroresPassword = validarPassword(inputs.password.value);
//
      //if (erroresPassword.length > 0) {
      //    mostrarError(inputs.password, "El input de contraseña no cumple los requisitos:\n" + erroresPassword.join("\n"));
      //    valido = false;
      //}


      return valido;

 
}



// Validación - función "Mensaje Error"
function mostrarError(input, mensaje) {
    input.classList.add('is-invalid');
    let feedback = input.nextElementSibling;
    if (!feedback || !feedback.classList.contains('invalid-feedback')) {
        feedback = document.createElement("div");
        feedback.classList.add("invalid-feedback");
        input.parentNode.appendChild(feedback);
    }
    feedback.innerText = mensaje;
}

//Restablecer FORMULARIOS
function resetearFormularioUsuario(form) {
    const inputs = form.querySelectorAll('input, select, textarea');
    
    inputs.forEach(input => {
        input.classList.remove('is-invalid');

        // Quitar mensajes de error personalizados
        const feedback = input.nextElementSibling;
        if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.remove(); 
        }
    });
}


// Validación - validar contraseña
function validarPassword(password) {
    const errores = [];

    if (password.length < 8) {
        errores.push("Debe tener al menos 8 caracteres.");
    }
    if (!/[a-z]/.test(password)) {
        errores.push("Debe incluir al menos una letra minúscula.");
    }
    if (!/[A-Z]/.test(password)) {
        errores.push("Debe incluir al menos una letra mayúscula.");
    }
    if (!/[0-9]/.test(password)) {
        errores.push("Debe incluir al menos un número.");
    }
    if (!/[^A-Za-z0-9]/.test(password)) {
        errores.push("Debe incluir al menos un símbolo (ej: !, @, #, $, etc.).");
    }

    return errores;
}


//Función para hacer formulario ENCUESTA editable
function cambiarEncuestaAEditable() {
    const form = document.getElementById('survey-readonly-editable-form');
    const editButton = document.getElementById('survey-readonly-editable-submit');
    const inputs = document.querySelectorAll('.form-check-input');
    const saveInput = document.getElementById('save-update-survey');
    const translations = window.translations || {};

    if (!form || !editButton) return;

    let modoEdicion = false;

    editButton.addEventListener('click', function (e) {
        e.preventDefault();

        if (!modoEdicion) {
            inputs.forEach(input => input.disabled = false);
            editButton.textContent = editButton.dataset.saveText || 'Guardar cambios';
            modoEdicion = true;
            return;
        }

        // Validaciones
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        const previousError = document.getElementById('survey-error-message');
        if (previousError) previousError.remove();

        const unanswered = [...form.querySelectorAll('input[required]')].filter(input => {
            const name = input.name;
            return !form.querySelector(`input[name="${name}"]:checked`);
        });

        unanswered.forEach(input => {
            const radios = form.querySelectorAll(`input[name="${input.name}"]`);
            radios.forEach(radio => radio.classList.add('is-invalid'));
        });

        if (unanswered.length > 0) {
            const warning = document.createElement('p');
            warning.id = 'survey-error-message';
            warning.className = 'text-danger';
            warning.textContent = translations.survey_error_required || 'Por favor responde todas las preguntas requeridas.';
            const container = document.querySelector('#titulo_edit_survey');
            container.appendChild(warning);
            return;
        }

        Swal.fire({
            title: '',
            html: `
                <div class="mb-2">
                    <i class="bi bi-question-circle-fill text-warning" style="font-size: 3rem;"></i>
                </div>
                <h5><strong>${translations.save_survey_tittle || '¿Guardar cambios?'}</strong></h5>
                <p>${translations.survey_text || '¿Estás seguro de que deseas guardar esta encuesta?'}</p>
            `,
            showCancelButton: true,
            confirmButtonText: translations.confirm_save || 'Sí, guardar',
            cancelButtonText: translations.cancel_save || 'Cancelar',
            customClass: {
                confirmButton: 'btn btn-warning m-2',
                cancelButton: 'btn btn-outline-secondary m-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                saveInput.value = 1;
                form.submit();
            }
        });
    });
    console.log('Función activada');
}


 




//TEMPORAL
// Función para crear alerta Bootstrap
function mostrarAlerta(mensaje, tipo = 'success') {
    const alerta = document.createElement('div');
    alerta.className = `alert alert-${tipo} alert-dismissible fade show m-3`;
    alerta.role = 'alert';
    alerta.innerHTML = `
        ${mensaje}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    document.body.prepend(alerta); 
}






