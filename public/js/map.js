        const msgDiv = document.getElementById('msg');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(success, error);
        } else {
            msgDiv.innerText = "Your browser does not support geolocation.";
        }

        function success(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            const map = L.map('map').setView([lat, lng], 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

            L.marker([lat, lng]).addTo(map).bindPopup("<b>Your Current Location</b>").openPopup();

                    
            const radius = 1000;
            const query = `
            [out:json];
            (
            node["tourism"="hotel"](around:${radius},${lat},${lng});
            node["tourism"="guest_house"](around:${radius},${lat},${lng});
            node["tourism"="apartment"](around:${radius},${lat},${lng});
            );
            out;
            `;

            fetch("https://overpass-api.de/api/interpreter", {
                method: "POST",
                body: query
            })
            .then(response => response.json())
            .then(data => {
                if (data.elements.length === 0) {
                    msgDiv.innerText = "No hotels found nearby.";
                    return;
                }

                data.elements.forEach(hotel => {
                    const hotelName = hotel.tags.name || "Unnamed Hotel";
                    L.marker([hotel.lat, hotel.lon])
                        .addTo(map)
                        .bindPopup(hotelName);
                });
            })
            .catch(() => {
                msgDiv.innerText = "An error occurred while fetching hotel data.";
            });

                    }

                function error(err) {
                const mapDiv = document.getElementById('map');
                
                mapDiv.style.display = 'none';

                msgDiv.innerHTML = `
                <div style="background-color: #f8d7da; color: #721c24; padding: 20px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;">
                                <strong>Cannot display map!</strong><br>
                                Location access was denied. To see hotels near you, please enable location permissions in your browser settings and refresh the page.
                            </div>
                `;

                console.warn(`ERROR(${err.code}): ${err.message}`);
            }
