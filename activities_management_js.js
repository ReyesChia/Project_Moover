document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('activity_grid');
    window.activitiesData.forEach(activity => {
        const card = document.createElement('div');
        const date_activity = new Date(activity.date);
        const date_format = date_activity.toLocaleDateString('es-ES', {weekday: 'long',month: 'long',day: 'numeric'});
        activity.time = activity.time.substring(0, 5);
        card.className = 'activity_card';
        console.log('ID:',activity.id_activity);
        card.innerHTML = `
            ${activity.image ? `<img class="image_activity" src="${activity.image}" alt="${activity.activity_name}">` 
            : `<img class="image_activity" src="../img/pilates-pequena.jpg" alt="${activity.activity_name}">` }
            <h3>${activity.activity_name}</h3>
            <p id="description">${activity.description}</p>
            <div class="content_card">
                <div class="first_content">                 
                    <p><img class="icon" src="../img/location-pin.svg" alt="Icono localización">${activity.ubication}, ${activity.city_activity}</p>
                    <p class="quotas">Plazas disponibles: ${activity.available_quotas}</p>
                </div>  
                <div class="second_content">
                    <p>${date_format}<img class="icon" src="../img/calendar.svg" alt="Icono de calendario"></p>
                    <p>${activity.time}<img class="icon" src="../img/clock.svg" alt="Icono de reloj"></p>
                </div>
            </div>
            <button type="button" id="${activity.id_activity}"  onclick="bookActivity(${activity.id_activity})" class="activity_book">Reservar</button>
        `;
        container.appendChild(card);
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const option_category = document.getElementById('categories');
    option_category.innerHTML =`<option value="">Buscar por categoría</option>`;
    const unique_category = [...new Set(window.activitiesData.map(activity => activity.category))];

    unique_category.forEach (activity => {
        option_category.innerHTML += `<option value="${activity}">${activity}</option>`;
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const option_city = document.getElementById('cities');
    option_city.innerHTML =`<option value="">Buscar por ciudad</option>`;
    const unique_city = [...new Set(window.activitiesData.map(activity => activity.city_activity))];

    unique_city.forEach (activity => {
        option_city.innerHTML += `<option value="${activity}">${activity}</option>`;
    });
});


function filterActivities(){
    const container = document.getElementById('activity_grid');
    container.innerHTML = '';
    let filtered_activities = window.activitiesData;
    const category_selected = document.getElementById('categories').value;
    const city_selected = document.getElementById('cities').value;
    
    if (category_selected !== ''){
        filtered_activities = filtered_activities.filter((activity) => activity.category === category_selected);
    }
    
    if (city_selected !== ''){
        filtered_activities = filtered_activities.filter((activity) => activity.city_activity === city_selected);
    }
    
    const full_selected_date = new Date (window.flatpickrCalendar?.selectedDates[0]);
    if (!isNaN(full_selected_date.getTime())){
        const selected_date = full_selected_date.toLocaleDateString('fr-CA') ;
        console.log('full: ' + full_selected_date);
        console.log('selected: ' + selected_date);

        if (selected_date) {
            filtered_activities = filtered_activities.filter(activity => activity.date === selected_date);
        }    
    }
    
    if (filtered_activities.length == 0){
        container.innerHTML = `<p>No hay actividades para los filtros aplicados</p>`;

    }else{
        
    filtered_activities.forEach(activity => {
        const card = document.createElement('div');
        const date_activity = new Date(activity.date);
        const date_format = date_activity.toLocaleDateString('es-ES', {weekday: 'long',month: 'long',day: 'numeric'});
        activity.time = activity.time.substring(0, 5);
        card.className = 'activity_card';
        
        card.innerHTML = `
            ${activity.image ? `<img class="image_activity" src="${activity.image}" alt="${activity.activity_name}">` 
            : `<img class="image_activity" src="../img/pilates-pequena.jpg" alt="${activity.activity_name}">` }
            <h3>${activity.activity_name}</h3>
            <p id="description">${activity.description}</p>
            <div class="content_card">
                <div class="first_content">
                    <p><img class="icon" src="../img/location-pin.svg" alt="Icono localización">${activity.ubication}, ${activity.city_activity}</p>
                    <p class="quotas">Plazas disponibles: ${activity.available_quotas}</p>
                </div>  
                <div class="second_content">
                    <p>${date_format}<img class="icon" src="../img/calendar.svg" alt="Icono de calendario"></p>
                    <p>${activity.time}<img class="icon" src="../img/clock.svg" alt="Icono de reloj"></p>
                </div>
            </div>
            <button type="button" id="${activity.id_activity}" onclick="bookActivity(${activity.id_activity})" class="activity_book">Reservar</button>
        `;
        
        container.appendChild(card);
        
    });
    }
    
}