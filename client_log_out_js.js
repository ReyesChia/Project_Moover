function closeSession (){
    var xhr = new XMLHttpRequest();
    
    xhr.open ('POST', '../client_log_out.php', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.withCredentials = true;
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        alert(response.message);
                        window.location.href = "../index.php";
                    } else {
                        console.error('Error en el servidor:', response.message);
                    }
                } catch (e) {
                    console.error('Error parseando JSON:', e);
                }
            } else {
                console.error('Error HTTP:', xhr.status, xhr.statusText);
            }
        }
    };
    xhr.send();
} 

