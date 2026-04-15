function bookActivity(id_activity){
    const xhr = new XMLHttpRequest();
    //comentario
    xhr.open ('POST', '../book_management.php', true);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.withCredentials = true;
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    console.log(xhr.responseText);
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        alert(response.message);
                        window.location.href = "activities.php";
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
    xhr.send(JSON.stringify(id_activity));
}


