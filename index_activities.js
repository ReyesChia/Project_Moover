document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('next_activities_grid');
    const activities = window.activitiesData;
    
    for (i=0; i<6;i++){    
        const activity = activities[i];
        const card = document.createElement('div');
        const date_format = new Date();
        activity.date = date_format.toLocaleDateString('es-ES', {weekday: 'long',month: 'long',day: 'numeric'});
        activity.time = activity.time.substring(0, 5);
        card.className = 'activity_card';
        
        card.innerHTML = `
            ${activity.image ? `<img class="image_activity" src="${activity.image}" alt="${activity.activity_name}">` :
                    `<img class="image_activity" src="img/pilates-pequena.jpg" alt="${activity.activity_name}">` }
            <h3>${activity.activity_name}</h3>
            <div class="content_card"> 
                <div class="first_content">
                    <p><img class="icon" src="img/location-pin.svg" alt="Icono localización">${activity.city_activity}</p>
                    <p class="quotas">Plazas disponibles: ${activity.available_quotas}</p>
                </div>
                <div class="second_content">
                    <p>${activity.date}<img class="icon" src="img/calendar.svg" alt="Icono de calendario"></p>
                    <p>${activity.time}<img class="icon" src="img/clock.svg" alt="Icono de reloj"></p>
                </div>
            </div>
            <button type="button" class="activity_book">Reservar</button>
        `;   
        container.appendChild(card);  
    };
});


