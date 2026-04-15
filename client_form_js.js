document.addEventListener('DOMContentLoaded', function() {
// Función para hablilitar el botón submit
function enableSaveButton() {
    const save_button = document.getElementById('save');
    const all_error_messages = document.querySelectorAll('#client_form .error_message');
    const required_inputs = document.querySelectorAll('#client_form input[required]');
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
    save_button.disabled = all_ok;
}       
//Validación de nombre en tiempo real
document.getElementById('name').addEventListener('input', function(){
    const name_regex = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]*$/;
    const error_name_message = document.getElementById('error_name');
    
    if (!name_regex.test(document.getElementById('name').value.trim())){
        error_name_message.textContent = "El nombre debe contener solo letras";
    }else{
        error_name_message.textContent = "";
        enableSaveButton();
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
        enableSaveButton();
    }
});


//Validación de email en tiempo real
document.getElementById('email').addEventListener('input', function() {
    //Validación con la expresión regular
    const email_regex = /^[a-zA-Z0-9._%+-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/;
    const error_email_message = document.getElementById('error_email');
    const email_value = this.value.trim();
    
    if (!email_regex.test(email_value)) {
        error_email_message.textContent = "El email debe ser válido";
        return; 
    }
    
    //Validación de que el email no existe en la BD
    fetch('../client_form_php.php', { 
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'email=' + encodeURIComponent(email_value)
    })
    .then(response => response.json())
    .then(data => {
        if (data.valid === false) {
            error_email_message.textContent = data.message;
        } else {
            error_email_message.textContent = "";
            enableSaveButton();
        }
    })
    .catch(error => {
        console.error('Error:', error);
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
    enableSaveButton();

});
    


//Validación del número de telefono en tiempo real
document.getElementById('phone').addEventListener('input', function(){
    const phone_regex = /^\d{9}$/;
    const error_phone_message = document.getElementById('error_phone');
    
    if (!phone_regex.test(document.getElementById('phone').value.trim())){
        error_phone_message.textContent = "El email debe ser válido";
    }else{
        error_phone_message.textContent = "";
        enableSaveButton();

    }
});

});


