
document.addEventListener('DOMContentLoaded', function() {
    
//Función para cambiar al siguiente paso
function changeStep(current_step, next_step){
    document.getElementById(current_step).style.display = "none";
    document.getElementById(next_step).style.display = "block";
}

//Disparadores para los botones de anterior y siguiente
document.getElementById("step1_next").addEventListener("click", function() {changeStep('step1', 'step2');});
document.getElementById("step2_back").addEventListener("click", function() {changeStep('step2', 'step1');});
document.getElementById("step2_next").addEventListener("click", function() {changeStep('step2', 'step3');});
document.getElementById("step3_back").addEventListener("click", function() {changeStep('step3', 'step2');});

// Función para hablilitar el botón siguiente del paso 1
function enableNextButton() {
    const next_button = document.getElementById('step1_next');
    const all_error_messages = document.querySelectorAll('#step1 .error_message');
    const required_inputs = document.querySelectorAll('#step1 input[required]');
    let all_ok = false;
        
    required_inputs.forEach(input => {
        if (input.value.trim() === '') {
            all_ok = true;
        }
    });
        
    all_error_messages.forEach(error => {
        if (error.textContent !== '') {
            all_ok = true;
        }
    });
    next_button.disabled = all_ok;
}
    
//Validación de nombre en tiempo real
document.getElementById('name').addEventListener('input', function(){
    const name_regex = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]*$/;
    const error_name_message = document.getElementById('error_name');
    
    if (!name_regex.test(document.getElementById('name').value.trim())){
        error_name_message.textContent = "El nombre debe contener solo letras";
    }else{
        error_name_message.textContent = "";
        enableNextButton();
    }
});
    

//Validación del apellido en tiempo real
document.getElementById('last_name').addEventListener('input', function(){
    const last_name_regex = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]*$/;
    const error_last_name_message = document.getElementById('error_last_name');
    
    if (!last_name_regex.test(document.getElementById('last_name').value.trim())){
        error_last_name_message.textContent = "El apellido debe contener solo letras";
    }else{
        error_last_name_message.textContent = "";
        enableNextButton();

    }
});


//Validación de email en tiempo real
document.getElementById('email').addEventListener('input', function() {
    const email_regex = /^[a-zA-Z0-9._%+-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/;
    const error_email_message = document.getElementById('error_email');
    const email_value = this.value.trim();
    
    if (!email_regex.test(email_value)) {
        error_email_message.textContent = "El email debe ser válido";
        return; 
    }
    
    fetch('../instructor_form_php.php', { 
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'email=' + encodeURIComponent(email_value)
    })
    .then(response => response.json())
    .then(data => {
         
        if (data.valido === false) {    
            error_email_message.textContent = data.mensaje;
        } else {            
            error_email_message.textContent = "";
            enableNextButton();
        }
    })
    .catch(error => {
        error_email_message.textContent = "Error al verificar el email";
    });
});

//Validación del password en tiempo real
document.getElementById('password').addEventListener('input', function(){
    const password = this.value
    const has_uppercase = /[A-Z]/.test(password);
    const has_number = /\d/.test(password);
    const has_specialchar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
    const min_length = 8;
    const has_min_length = password.length >= min_length;
    let error_password_message = "";
    
    if (!has_min_length){
        error_password_message = "La contraseña debe tener al menos 8 caracteres";
    }else if (!has_uppercase){
        error_password_message = "La contraseña debe tener al menos una mayúscula";
    }else if (!has_number){
        error_password_message ="La contraseña debe tener al menos un número";
    }else if (!has_specialchar){
        error_password_message = "La contraseña debe contener al menos un carácter especial";
    }

    document.getElementById('error_password').textContent = error_password_message;
    enableNextButton();

});
    


//Validación del número de telefono en tiempo real
document.getElementById('phone').addEventListener('input', function(){
    const phone_regex = /^\d{9}$/;
    const error_phone_message = document.getElementById('error_phone');
    
    if (!phone_regex.test(document.getElementById('phone').value.trim())){
        error_phone_message.textContent = "El email debe ser válido";
    }else{
        error_phone_message.textContent = "";
        enableNextButton();
    }
});


document.getElementById('check_contract').addEventListener('change', function() {   
    if (this.checked) {
        document.getElementById('step2_next').disabled = false;
    } else {
        document.getElementById('step2_next').disabled = true;
    }
});

});


