function initMap() {
    var points = [
        {
            id: 1,
            name: 'ПВЗ Myrma Центральный',
            address: 'г. Москва, ул. Тверская, д. 15',
            phone: '+7 (999) 000-00-01',
            schedule: 'Пн–Пт: 10:00–20:00, Сб: 11:00–18:00',
            coords: [55.7558, 37.6173],
            color: '#D6A53C'
        },
        {
            id: 2,
            name: 'ПВЗ Myrma Северный',
            address: 'г. Москва, ул. Ленинградское шоссе, д. 45',
            phone: '+7 (999) 000-00-02',
            schedule: 'Пн–Пт: 09:00–21:00, Сб: 10:00–19:00',
            coords: [55.8300, 37.5200],
            color: '#ECD198'
        },
        {
            id: 3,
            name: 'ПВЗ Myrma Южный',
            address: 'г. Москва, ул. Варшавское шоссе, д. 28',
            phone: '+7 (999) 000-00-03',
            schedule: 'Пн–Пт: 10:00–20:00, Сб: 11:00–18:00',
            coords: [55.6500, 37.6200],
            color: '#E67E22'
        },
        {
            id: 4,
            name: 'ПВЗ Myrma Восточный',
            address: 'г. Москва, ул. Щёлковское шоссе, д. 12',
            phone: '+7 (999) 000-00-04',
            schedule: 'Пн–Пт: 10:00–19:00, Сб: 11:00–17:00',
            coords: [55.7800, 37.8000],
            color: '#A67C4E'
        },
        {
            id: 5,
            name: 'ПВЗ Myrma Западный',
            address: 'г. Москва, ул. Рублёвское шоссе, д. 8',
            phone: '+7 (999) 000-00-05',
            schedule: 'Пн–Пт: 10:00–21:00, Сб: 10:00–18:00',
            coords: [55.7200, 37.4500],
            color: '#B8946A'
        }
    ];

    var map = new ymaps.Map('map', {
        center: [55.7558, 37.6173],
        zoom: 11,
        controls: ['zoomControl', 'fullscreenControl']
    });

    points.forEach(function(point) {
        var placemark = new ymaps.Placemark(
            point.coords,
            {
                balloonContent: `
                    <div style="font-family: 'IM Fell Great Primer SC', serif; padding:10px 6px; min-width:240px; max-width:300px;">
                        <h3 style="color: ${point.color}; font-size:18px; margin:0 0 8px 0; border-bottom:2px solid ${point.color}; padding-bottom:10px;">
                            ${point.name}
                        </h3>
                        <p style="margin:6px 0; color:#2C2C2C; font-size:14px;">
                            <span style="color:#7A7A7A;"></span> ${point.address}
                        </p>
                        <p style="margin:6px 0; color:#2C2C2C; font-size:14px;">
                            <span style="color:#7A7A7A;"></span> ${point.phone}
                        </p>
                        <p style="margin:8px 0 4px 0; color:#7A7A7A; font-size:13px; border-top:1px solid #f0ebe5; padding-top:8px;">
                            ${point.schedule}
                        </p>
                    </div>
                `,
                hintContent: point.name
            },
            {
                preset: 'islands#goldDotIcon',
                draggable: false
            }
        );
        
        map.geoObjects.add(placemark);
    });

    var bounds = map.geoObjects.getBounds();
    if (bounds) {
        map.setBounds(bounds, {
            checkZoomRange: true,
            zoomMargin: 60
        });
    }
}