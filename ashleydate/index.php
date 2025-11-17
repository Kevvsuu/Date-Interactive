<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Will You Date Me?</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Parisienne&family=Poppins:wght@300;400;500;600&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffc3e1 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Floating hearts animation */
        .hearts-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        
        .heart-float {
            position: absolute;
            font-size: 20px;
            color: rgba(255, 255, 255, 0.3);
            animation: floatUp 15s infinite;
        }
        
        @keyframes floatUp {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }
        
        .dancing-font {
            font-family: 'Dancing Script', cursive;
        }
        
        .parisienne-font {
            font-family: 'Parisienne', cursive;
        }
        
        .heart {
            color: #ff4d6d;
            animation: heartbeat 1.5s ease-in-out infinite both;
        }
        
        @keyframes heartbeat {
            from {
                transform: scale(1);
                transform-origin: center center;
                animation-timing-function: ease-out;
            }
            10% {
                transform: scale(0.91);
                animation-timing-function: ease-in;
            }
            17% {
                transform: scale(0.98);
                animation-timing-function: ease-out;
            }
            33% {
                transform: scale(0.87);
                animation-timing-function: ease-in;
            }
            45% {
                transform: scale(1);
                animation-timing-function: ease-out;
            }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0% { transform: translate(0, 0px); }
            50% { transform: translate(0, -15px); }
            100% { transform: translate(0, 0px); }
        }
        
        /* Photo booth frame */
        .photo-booth-frame {
            position: relative;
            width: 150px;
            height: 180px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            padding: 12px;
            transform: rotate(-2deg);
            transition: transform 0.3s ease;
        }
        
        .photo-booth-frame:hover {
            transform: rotate(0deg) scale(1.05);
        }
        
        .photo-booth-inner {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ff6b9d 0%, #ffc3e1 100%);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            text-align: center;
            padding: 15px;
        }
        
        .photo-strips {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        
        .photo-strip {
            flex: 1;
            background: white;
            border: 2px solid #ddd;
            border-radius: 3px;
        }

        /* Photo booth positioning for desktop */
        .photo-booth-left {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%) rotate(-5deg);
        }

        .photo-booth-right {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%) rotate(5deg);
        }

        /* Photo booth positioning for mobile */
        .photo-booth-top {
            position: absolute;
            top: -100px;
            left: 50%;
            transform: translateX(-50%) rotate(-3deg);
            display: none;
        }

        .photo-booth-bottom {
            position: absolute;
            bottom: -100px;
            left: 50%;
            transform: translateX(-50%) rotate(3deg);
            display: none;
        }

        @media (max-width: 768px) {
            .photo-booth-left,
            .photo-booth-right {
                display: none !important;
            }
            
            .photo-booth-top,
            .photo-booth-bottom {
                display: block !important;
            }
            
            .photo-booth-top {
                top: -90px;
            }
            
            .photo-booth-bottom {
                bottom: -90px;
            }
            
            #step2 {
                padding-top: 120px !important;
                padding-bottom: 120px !important;
            }
        }
        
        /* Sparkle effect */
        .sparkle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
            animation: sparkle 2s infinite;
        }
        
        @keyframes sparkle {
            0%, 100% {
                opacity: 0;
                transform: scale(0);
            }
            50% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        #map {
            height: 400px;
            width: 100%;
            border-radius: 12px;
            z-index: 1;
        }
        
        .restaurant-marker {
            background: white;
            border: 2px solid #ff4d6d;
            border-radius: 8px;
            padding: 8px 12px;
            font-weight: 500;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .slide-in {
            animation: slideIn 0.5s ease-out forwards;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .no-btn {
            transition: all 0.1s ease;
            position: relative;
        }
        
        /* Glass morphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Romantic glow effect */
        .romantic-glow {
            box-shadow: 0 0 30px rgba(255, 107, 157, 0.3),
                        0 0 60px rgba(255, 107, 157, 0.2),
                        0 0 90px rgba(255, 107, 157, 0.1);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <!-- Floating hearts background -->
    <div class="hearts-background" id="heartsContainer"></div>
    
    <!-- Header -->
    <div class="absolute top-0 left-0 w-full h-20 bg-gradient-to-b from-black/20 to-transparent z-10 flex items-center justify-center">
        <h1 class="parisienne-font text-3xl md:text-4xl text-white font-bold drop-shadow-lg">
            <i class="fas fa-heart heart mr-2"></i>A Special Invitation<i class="fas fa-heart heart ml-2"></i>
        </h1>
    </div>
    
    <div class="max-w-2xl w-full glass rounded-3xl shadow-2xl overflow-hidden mt-16 slide-in romantic-glow relative z-10">
        <!-- Step 1: Initial Question -->
        <div id="step1" class="p-8 md:p-12 text-center">
            <div class="mb-8 flex justify-center">
                <!-- <div class="photo-booth-frame floating">
                    <div class="photo-booth-inner">
                        <div>
                            <i class="fas fa-camera text-4xl mb-2 opacity-50"></i>
                            <p class="text-xs">Your Photo Here</p>
                            <p class="text-xs mt-1 opacity-75">Place your favorite picture</p>
                        </div>
                    </div>
                    <div class="photo-strips">
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                    </div>
                </div> -->
            </div>
            
            <h2 class="dancing-font text-4xl md:text-6xl text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-rose-500 mb-4 leading-tight">
                Do you love me really????
            </h2>
            <p class="text-gray-700 text-lg mb-10">Please choose your answer <i class="fas fa-smile-wink text-yellow-500"></i></p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <button id="yesBtn1" class="px-12 py-4 bg-gradient-to-r from-green-400 to-emerald-500 text-white rounded-full font-semibold shadow-lg hover:from-green-500 hover:to-emerald-600 transition-all transform hover:scale-110 text-lg">
                    Yes! <i class="fas fa-heart ml-2"></i>
                </button>
                <button id="noBtn1" class="no-btn px-12 py-4 bg-gradient-to-r from-pink-400 to-rose-400 text-white rounded-full font-semibold shadow-lg hover:from-pink-500 hover:to-rose-500 transition-all text-lg">
                    No <i class="fas fa-heart-broken ml-2"></i>
                </button>
            </div>
        </div>
        

        <div id="step2" class="p-8 md:p-12 text-center hidden relative">
            <div class="photo-booth-top floating">
                <!-- <div class="photo-booth-frame">
                    <div class="photo-booth-inner">
                        <div>
                            <i class="fas fa-heart text-3xl mb-2 opacity-50"></i>
                            <p class="text-xs">Our Memory</p>
                        </div>
                    </div>
                    <div class="photo-strips">
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                    </div>
                </div> -->
            </div>

            <!-- Left photo booth (desktop only)
            <div class="photo-booth-left floating">
                <div class="photo-booth-frame">
                    <div class="photo-booth-inner">
                        <div>
                            <i class="fas fa-heart text-3xl mb-2 opacity-50"></i>
                            <p class="text-xs">Our Memory</p>
                        </div>
                    </div>
                    <div class="photo-strips">
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                    </div>
                </div>
            </div> -->

            <!-- Right photo booth (desktop only)
            <div class="photo-booth-right floating" style="animation-delay: 0.5s;">
                <div class="photo-booth-frame">
                    <div class="photo-booth-inner">
                        <div>
                            <i class="fas fa-star text-3xl mb-2 opacity-50"></i>
                            <p class="text-xs">Special Moment</p>
                        </div>
                    </div>
                    <div class="photo-strips">
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                    </div>
                </div>
            </div> -->

            <!-- Bottom photo booth (mobile only)
            <div class="photo-booth-bottom floating" style="animation-delay: 0.5s;">
                <div class="photo-booth-frame">
                    <div class="photo-booth-inner">
                        <div>
                            <i class="fas fa-star text-3xl mb-2 opacity-50"></i>
                            <p class="text-xs">Special Moment</p>
                        </div>
                    </div>
                    <div class="photo-strips">
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                        <div class="photo-strip"></div>
                    </div>
                </div>
            </div> -->

            <div class="mb-8">
                <div class="text-8xl mb-4">
                    <i class="fas fa-heart text-pink-500 heart"></i>
                </div>
            </div>
            
            <h2 class="dancing-font text-4xl md:text-6xl text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-rose-500 mb-4 leading-tight">
                Can I take you on a date?
            </h2>
            <p class="text-gray-700 text-lg mb-10">I promise it will be unforgettable! <i class="fas fa-sparkles text-yellow-500"></i></p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center">
                <button id="yesBtn2" class="px-12 py-4 bg-gradient-to-r from-green-400 to-emerald-500 text-white rounded-full font-semibold shadow-lg hover:from-green-500 hover:to-emerald-600 transition-all transform hover:scale-110 text-lg">
                    Yes Please! <i class="fas fa-heart ml-2"></i>
                </button>
                <button id="noBtn2" class="no-btn px-12 py-4 bg-gradient-to-r from-pink-400 to-rose-400 text-white rounded-full font-semibold shadow-lg hover:from-pink-500 hover:to-rose-500 transition-all text-lg">
                    Maybe Not <i class="fas fa-times ml-2"></i>
                </button>
            </div>
        </div>
        
        <!-- Step 3: Date Form -->
        <div id="step3" class="p-8 md:p-12 hidden">
            <div class="text-center mb-8">
                <h2 class="dancing-font text-4xl md:text-5xl text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-rose-500 mb-2">Let's Plan Our Date!</h2>
                <p class="text-gray-700 text-lg">Fill in the details below <i class="fas fa-heart heart"></i></p>
            </div>
            
            <form id="dateForm" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-800 mb-2 font-semibold" for="date">
                            <i class="fas fa-calendar text-pink-500 mr-2"></i>Date <span class="text-pink-500">*</span>
                        </label>
                        <input type="date" id="date" name="date" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all">
                    </div>
                    
                    <div>
                        <label class="block text-gray-800 mb-2 font-semibold" for="time">
                            <i class="fas fa-clock text-pink-500 mr-2"></i>Time <span class="text-pink-500">*</span>
                        </label>
                        <input type="time" id="time" name="time" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all">
                    </div>
                </div>
                
                <div>
                    <label class="block text-gray-800 mb-2 font-semibold" for="fullname">
                        <i class="fas fa-user text-pink-500 mr-2"></i>Full Name <span class="text-pink-500">*</span>
                    </label>
                    <input type="text" id="fullname" name="fullname" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all" placeholder="Enter your full name">
                </div>
                
                <div>
                    <label class="block text-gray-800 mb-2 font-semibold" for="email">
                        <i class="fas fa-envelope text-pink-500 mr-2"></i>Email Address <span class="text-pink-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all" placeholder="Enter your email address">
                </div>
                
                <div>
                    <label class="block text-gray-800 mb-2 font-semibold">
                        <i class="fas fa-utensils text-pink-500 mr-2"></i>Select a Restaurant <span class="text-pink-500">*</span>
                    </label>
                    <p class="text-sm text-gray-600 mb-3">Click on a restaurant marker on the map to select</p>
                    
                    <div id="map" class="mb-4 shadow-lg"></div>
                    
                    <div id="selectedRestaurant" class="hidden p-4 bg-gradient-to-r from-pink-50 to-rose-50 rounded-xl border-2 border-pink-200">
                        <h3 class="font-semibold text-pink-700 flex items-center">
                            <i class="fas fa-map-marker-alt mr-2"></i>Selected Restaurant:
                        </h3>
                        <p id="restaurantName" class="text-gray-800 font-medium mt-1"></p>
                        <p id="restaurantLocation" class="text-gray-600 text-sm mt-1"></p>
                        <input type="hidden" id="restaurant" name="restaurant">
                    </div>

                    <!-- SM Baliwag Specific Options -->
                    <div id="smBaliwagsOptions" class="hidden mt-4 p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border-2 border-purple-200">
                        <label class="block text-gray-800 mb-2 font-semibold">
                            <i class="fas fa-store text-purple-500 mr-2"></i>Choose Establishment in SM Baliwag <span class="text-pink-500">*</span>
                        </label>
                        <select id="smEstablishment" name="sm_establishment" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all">
                            <option value="">Select an establishment...</option>
                            <option value="Jollibee">Jollibee</option>
                            <option value="McDonald's">McDonald's</option>
                            <option value="KFC">KFC</option>
                            <option value="Chowking">Chowking</option>
                            <option value="Mang Inasal">Mang Inasal</option>
                            <option value="Tokyo Tokyo">Tokyo Tokyo</option>
                            <option value="Shakey's">Shakey's</option>
                            <option value="Pizza Hut">Pizza Hut</option>
                            <option value="Greenwich">Greenwich</option>
                            <option value="Goldilocks">Goldilocks</option>
                            <option value="Starbucks">Starbucks</option>
                            <option value="Bo's Coffee">Bo's Coffee</option>
                            <option value="Army Navy">Army Navy</option>
                            <option value="Pancake House">Pancake House</option>
                            <option value="Other">Other (Please specify below)</option>
                        </select>

                        <!-- Other establishment input (shown when "Other" is selected) -->
                        <div id="otherEstablishmentDiv" class="hidden mt-3">
                            <input type="text" id="otherEstablishment" name="other_establishment" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all" placeholder="Please specify the establishment...">
                        </div>
                    </div>
                </div>

                <!-- Meet Up Location -->
                <div>
                    <label class="block text-gray-800 mb-2 font-semibold" for="meetup">
                        <i class="fas fa-map-pin text-pink-500 mr-2"></i>Meet Up Location <span class="text-pink-500">*</span>
                    </label>
                    <input type="text" id="meetup" name="meetup" required class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:border-pink-400 transition-all" placeholder="Where should we meet? (e.g., Your place, Coffee shop, etc.)">
                </div>
                
                <div class="text-center pt-6">
                    <button type="submit" class="px-10 py-4 bg-gradient-to-r from-pink-500 to-rose-500 text-white rounded-full font-semibold shadow-lg hover:from-pink-600 hover:to-rose-600 transition-all transform hover:scale-105 text-lg">
                        Confirm Our Date <i class="fas fa-heart ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Success Message -->
        <div id="successMessage" class="p-8 md:p-12 text-center hidden">
            <div class="w-32 h-32 mx-auto mb-6 rounded-full bg-gradient-to-r from-green-400 to-emerald-500 flex items-center justify-center shadow-xl">
                <i class="fas fa-check text-6xl text-white"></i>
            </div>
            
            <h2 class="dancing-font text-4xl md:text-5xl text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-rose-500 mb-4">Thank You!</h2>
            <p class="text-gray-700 text-lg mb-2">I'm so excited for our date!</p>
            <p class="text-gray-700 text-lg mb-6">I'll contact you soon with the details.</p>
            
            <div class="text-7xl heart">
                <i class="fas fa-heart"></i>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Create floating hearts
        function createFloatingHearts() {
            const container = document.getElementById('heartsContainer');
            const heartCount = 20;
            
            for (let i = 0; i < heartCount; i++) {
                const heart = document.createElement('div');
                heart.className = 'heart-float';
                heart.innerHTML = '❤';
                heart.style.left = Math.random() * 100 + '%';
                heart.style.animationDelay = Math.random() * 15 + 's';
                heart.style.fontSize = (Math.random() * 20 + 15) + 'px';
                container.appendChild(heart);
            }
        }
        
        createFloatingHearts();
        
        // Step navigation
        const step1 = document.getElementById('step1');
        const step2 = document.getElementById('step2');
        const step3 = document.getElementById('step3');
        const successMessage = document.getElementById('successMessage');
        
        // Step 1 buttons
        const yesBtn1 = document.getElementById('yesBtn1');
        const noBtn1 = document.getElementById('noBtn1');
        
        // Step 2 buttons
        const yesBtn2 = document.getElementById('yesBtn2');
        const noBtn2 = document.getElementById('noBtn2');
        
        // Form
        const dateForm = document.getElementById('dateForm');
        
        // SM Establishment dropdown handler
        const smEstablishment = document.getElementById('smEstablishment');
        const otherEstablishmentDiv = document.getElementById('otherEstablishmentDiv');
        const otherEstablishment = document.getElementById('otherEstablishment');
        
        smEstablishment.addEventListener('change', function() {
            if (this.value === 'Other') {
                otherEstablishmentDiv.classList.remove('hidden');
                otherEstablishment.required = true;
            } else {
                otherEstablishmentDiv.classList.add('hidden');
                otherEstablishment.required = false;
                otherEstablishment.value = '';
            }
        });
        
        // Map variables
        let map;
        let selectedMarker = null;
        let selectedRestaurantInfo = null;
        
        // Initialize the map
        function initMap() {
            // Center map on Baliwag area
            map = L.map('map').setView([14.9547, 120.8960], 12);
            
            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);
            
            // Define restaurants in Baliwag and Pulilan areas
            const restaurants = [
                {
                    name: "SM City Baliwag",
                    location: "Baliwag Bypass Road, Baliwag, Bulacan",
                    coords: [14.9601687, 120.8903531],
                    type: "Shopping Mall & Restaurants",
                    isMall: true
                },
                {
                    name: "Ramaki",
                    location: "Baliwag, Bulacan",
                    coords: [14.9645884, 120.8999387],
                    type: "Japanese Restaurant",
                    isMall: false
                },
            ];
            
            // Add restaurant markers to the map
            restaurants.forEach(restaurant => {
                const marker = L.marker(restaurant.coords)
                    .addTo(map)
                    .bindPopup(`
                        <div class="restaurant-marker">
                            <h3 class="font-bold text-lg">${restaurant.name}</h3>
                            <p class="text-sm">${restaurant.location}</p>
                            <p class="text-xs text-gray-500">${restaurant.type}</p>
                            <button class="mt-2 px-3 py-1 bg-pink-500 text-white rounded-full text-xs select-restaurant" data-name="${restaurant.name}" data-location="${restaurant.location}" data-ismall="${restaurant.isMall}">Select</button>
                        </div>
                    `);
                
                // Add click event to the marker
                marker.on('click', function() {
                    selectRestaurant(restaurant);
                });
                
                // Also add event listener to the select button in the popup
                marker.on('popupopen', function() {
                    const selectBtn = document.querySelector('.select-restaurant');
                    if (selectBtn) {
                        selectBtn.addEventListener('click', function() {
                            selectRestaurant(restaurant);
                        });
                    }
                });
            });
        }
        
        // Select a restaurant
        function selectRestaurant(restaurant) {
            selectedRestaurantInfo = restaurant;
            
            // Update the selected restaurant display
            document.getElementById('restaurantName').textContent = restaurant.name;
            document.getElementById('restaurantLocation').textContent = restaurant.location;
            document.getElementById('restaurant').value = `${restaurant.name} - ${restaurant.location}`;
            document.getElementById('selectedRestaurant').classList.remove('hidden');
            
            // Show SM Baliwag options if it's a mall
            const smOptions = document.getElementById('smBaliwagsOptions');
            if (restaurant.isMall && restaurant.name === "SM City Baliwag") {
                smOptions.classList.remove('hidden');
                document.getElementById('smEstablishment').required = true;
            } else {
                smOptions.classList.add('hidden');
                document.getElementById('smEstablishment').required = false;
                document.getElementById('smEstablishment').value = '';
                otherEstablishmentDiv.classList.add('hidden');
                otherEstablishment.required = false;
                otherEstablishment.value = '';
            }
            
            // Close any open popups
            map.closePopup();
        }
        
        // Initialize the map when step3 is shown
        function showStep3() {
            step1.classList.add('hidden');
            step2.classList.add('hidden');
            step3.classList.remove('hidden');
            
            // Initialize map if not already done
            if (!map) {
                setTimeout(() => {
                    initMap();
                }, 100);
            }
        }
        
        // Step 1: Yes button
        yesBtn1.addEventListener('click', function() {
            step1.classList.add('hidden');
            step2.classList.remove('hidden');
        });
        
        // Step 2: Yes button
        yesBtn2.addEventListener('click', function() {
            showStep3();
        });
        
        // Make "No" buttons move randomly (works on mobile with touch)
        function setupNoButton(button) {
            function moveButton() {
                const maxX = window.innerWidth > 640 ? 200 : 100;
                const maxY = window.innerWidth > 640 ? 200 : 100;
                const x = Math.random() * maxX - (maxX / 2);
                const y = Math.random() * maxY - (maxY / 2);
                
                button.style.transform = `translate(${x}px, ${y}px)`;
            }
            
            // Mouse events
            button.addEventListener('mouseover', moveButton);
            
            // Touch events for mobile
            button.addEventListener('touchstart', function(e) {
                e.preventDefault();
                moveButton();
            });
            
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Add a little bounce effect when clicked
                button.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    button.style.transform = '';
                }, 150);
            });
        }
        
        // Apply the moving effect to both "No" buttons
        setupNoButton(noBtn1);
        setupNoButton(noBtn2);
        
        // Form submission
        dateForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate restaurant selection
            if (!selectedRestaurantInfo) {
                alert('Please select a restaurant from the map');
                return;
            }

            // Validate SM establishment selection if SM Baliwag is selected
            const smOptions = document.getElementById('smBaliwagsOptions');
            if (!smOptions.classList.contains('hidden')) {
                const smEstValue = document.getElementById('smEstablishment').value;
                if (!smEstValue) {
                    alert('Please select an establishment in SM Baliwag');
                    return;
                }
                
                // Validate other establishment if "Other" is selected
                if (smEstValue === 'Other' && !otherEstablishment.value.trim()) {
                    alert('Please specify the establishment name');
                    return;
                }
            }
            
            // Show loading state
            const submitBtn = dateForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
            submitBtn.disabled = true;
            
            // Prepare form data
            const formData = new FormData(dateForm);
            
            // Send data to server
            fetch('process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    step3.classList.add('hidden');
                    successMessage.classList.remove('hidden');
                } else {
                    alert('There was an error submitting the form. Please try again.');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('There was an error submitting the form. Please try again.');
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('date').setAttribute('min', today);
    </script>
</body>
</html>