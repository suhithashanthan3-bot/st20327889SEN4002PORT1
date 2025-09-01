-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 01, 2025 at 06:35 AM
-- Server version: 5.7.31
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tourism_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `package_type` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `duration_days` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `dob` date DEFAULT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `trip_purpose` varchar(255) NOT NULL,
  `id_type` varchar(50) DEFAULT NULL,
  `id_number` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nationality` varchar(255) DEFAULT NULL,
  `home_address` varchar(255) DEFAULT NULL,
  `hotel_name` varchar(255) DEFAULT NULL,
  `hotel_photo_url` varchar(255) DEFAULT NULL,
  `hotel_features` text,
  `booking_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `bookings_user_fk` (`user_id`),
  KEY `bookings_tour_fk` (`tour_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `id_card_number` varchar(50) DEFAULT NULL,
  `email_address` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_address` (`email_address`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tours`
--

DROP TABLE IF EXISTS `tours`;
CREATE TABLE IF NOT EXISTS `tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `country` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `family_price` decimal(10,2) NOT NULL,
  `couple_price` decimal(10,2) NOT NULL,
  `friends_price` decimal(10,2) NOT NULL,
  `solo_price` decimal(10,2) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `hotel_name` varchar(255) NOT NULL,
  `hotel_photo_url` varchar(255) DEFAULT NULL,
  `hotel_features` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tours`
--

INSERT INTO `tours` (`id`, `country`, `destination`, `description`, `family_price`, `couple_price`, `friends_price`, `solo_price`, `image_url`, `hotel_name`, `hotel_photo_url`, `hotel_features`) VALUES
(37, 'Spain', 'Barcelona ', 'Barcelona Madrid, Seville, Granada, San Sebastian, Girona, Pamplona, Tossa De Mar, Valencia, Benidorm, Palma de Mallorca, Bilbao, Cadiz, CÃ³rdoba and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '18000.00', '10000.00', '25000.00', '6000.00', 'https://imageio.forbes.com/specials-images/imageserve/67a4f0d506942295f42ead26/Panoramic-view-of-Donisti-san-sebastian-at-sunset--Euskadi--Spain/0x0.jpg?crop=1281,720,x337,y0,safe&height=399&width=711&fit=bounds', 'Hyatt Regency Barcelona Tower hotel', 'https://assets.hyatt.com/content/dam/hyatt/hyattdam/images/2020/01/26/0418/Hyatt-Regency-Barcelona-Tower-P077-Executive-Suite-King.jpg/Hyatt-Regency-Barcelona-Tower-P077-Executive-Suite-King.16x9.jpg?imwidth=1920', '\"5 star hotel in spain\" .360-degree city views, a large conference and event center, multiple dining options including Azimut and Terrum restaurants, Club & Spa with its pools, fitness classes, and tennis courts. Other features include a 24-hour fitness center, a seasonal outdoor pool, free internet, business services, laundry, and a pet-friendly policy. '),
(38, 'Germany', 'Berlin and Munich', 'He Brandenburg Gate, the Reichstag, the Berlin Wall Memorial, Museum Island, and the Holocaust Memorial, Cologne Cathedral and \"Professional guides will be provided as part of the tour\"\r\n', '20000.00', '11000.00', '25000.00', '6000.00', 'https://visitukraine.today/media/blog/previews/MAdDcEZ440YA5DsTrKcdIZsfOJArtLi4FFu9t9VF.png', 'Sonnenalp Resort', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/287846646.jpg?k=00c13c72b5064857b4fff442b92a4b0a328199127b15caedb274603cadc9081c&o=&hp=1', '\"5 star hotel in Germany\" world-class golf, a luxury spa, gourmet cuisine at four restaurants, and a variety of sophisticated leisure activities for all ages, including indoor and outdoor pools, a fitness center, and a ski school. Guests can also enjoy designer shops on-site, a free children\'s club, and even free use of Audi cars,free wifi'),
(39, 'Greece', 'Athens', 'The Acropolis (with the Parthenon) and its museum, the ancient Roman Agora and the well-preserved Temple of Hephaestus, the historic Panathenaic Stadium, and the charming Plaka neighborhood and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '26000.00', '18000.00', '30000.00', '8000.00', 'https://images.ctfassets.net/wv75stsetqy3/18jOEJrhKM7WA81nkCKZV8/6f70df258ed1233d5c3a8e3f01298b06/Greece.jpg?q=60&fit=fill&fm=webp', 'Four seasons astir palace hotel ', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/248326120.jpg?k=32b761a54d7e6a10aa6b1163505e08816eea6f8cb82e9e7c710c2a6e9c610b4c&o=&hp=1', '\"5 star hotel in Greece\" luxury accommodations, including rooms, suites, and villas, along with private sandy beaches, multiple pools, and a holistic spa featuring ancient remedies. The resort boasts eight restaurants, lounges, and bars, a fitness center, free Wi-Fi and parking, and an airport shuttle service. Guests can also utilize the hotel\'s meeting facilities and enjoy the beautiful surroundings on the Athenian Riviera.'),
(40, 'Canada', 'Toronto', 'Niagara Falls, the majestic Canadian Rockies with Banff and Jasper National Parks, the culturally rich cities of Toronto, Montreal, and Quebec City, and the scenic landscapes of Vancouver and Vancouver Island and \"Professional guides will be provided as part of the tour\"\r\n', '30000.00', '18000.00', '36000.00', '10000.00', 'https://hblimg.mmtcdn.com/content/hubble/img/dest_img/mmt/activities/m_Toronto_destination_main_1_l_572_1000.jpg', 'fairmont le chateau frontenac hotel', 'https://d19lgisewk9l6l.cloudfront.net/assetbank/Fairmont_Le_Chateau_Frontenac_119073.jpg', '\"5 star hotel in canada\" luxurious rooms and suites with city or river views, on-site restaurants and bars, a spa, and an indoor pool, along with a health club, business center, and shopping. The historic landmark blends modern comfort with classic design and provides services like a concierge, gift shop, and access to the surrounding Old Quebec and free wify'),
(42, 'Thailand', 'Bangkok', 'Bangkok, Chiang Mai, islands of Phuket, Koh Samui, Krabi, Old Phuket Town, Kathu Waterfall, Karon Viewpoint, Big Buddha, Phi Phi Islands and \"Professional guides will be provided as part of the tour\" ', '18000.00', '11000.00', '22000.00', '6000.00', 'https://www.travelandleisure.com/thmb/nDDNqO2EctQhiIfZrxeXTF47zhE=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/TAL-koh-phi-phi-PLACESTHAILAND1023-09b9d347b3cd4844b4ae19e4e06a9a6d.jpg', 'JW Marriott Hotel Bangkok', 'https://cache.marriott.com/is/image/marriotts7prod/jw-bkkdt-nature-suite-bedroom-20463:Classic-Hor?wid=1300&fit=constrain', '\"5 star hotel in Thailand\" 8 diverse dining and bar options including the acclaimed New York Steakhouse, a health club with a gym, sauna, and jacuzzi, a swimming pool, a spa, flexible meeting and event spaces, a business center, and free on-site parking. Located near the BTS Skytrain, the hotel offers convenient access to business and shopping districts and provides amenities such as free Wi-Fi, room service, and airport transfers.'),
(43, 'South korea', 'Seoul', 'the vibrant capital city of Seoul, Myeongdong, Gyeongju, Busan, Gamcheon Culture Village, National Museum Of Korea, Bukchon Hanok Village, N Seoul Tower and \"Professional guides will be provided as part of the tour\"', '24000.00', '13000.00', '31000.00', '8000.00', 'https://dailytravelpill.com/wp-content/uploads/2019/02/seoul-temple-sunset.jpg', 'Banyan Tree Club & Spa Seoul', 'https://www.banyantree.com/assets/2021-10/btkrse-accommodation-banner.jpg', '\"5 star hotel in South korea\" In-room relaxation pools, spacious suites, and panoramic views of Seoul and Namsan Mountain, as well as a top-tier spa with treatments and wellness facilities like aerobics. The 5-star property provides an escape from the city with a tranquil location and a focus on privacy and understated luxury, a hallmark of the Banyan Tree brand and free wifi'),
(44, 'Sri Lanka', 'Colombo', 'Sigiriya rock fortress, the ancient temples of Polonnaruwa and Anuradhapura, the sacred Temple of the Tooth in Kandy, Galle Fort, Adam\'s Peak, Ella, Yala National Park and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '21000.00', '13000.00', '25000.00', '6000.00', 'https://theportuguesetraveler.com/wp-content/uploads/2024/11/colombo-sri-lanka-drone-view-1.jpg.webp', 'ITC Ratnadipa a luxury collection hotel colombo', 'https://r1imghtlak.mmtcdn.com/f50c0ce5-2368-4079-96b5-b73e8e55e1e5.jpg', '\"5 star hotel in Sri Lanka\" luxury accommodations with private balconies, multiple restaurants with diverse cuisines, a high-rise infinity pool on the Sky Bridge offering panoramic views, a full-service spa, a fitness center, and LEED Platinum certified sustainable design. It is located between the Indian Ocean and Beira Lake, offering a prime location with easy access to Galle Face Beach and shopping destinations and free wifi'),
(45, 'Singapore', 'Singapore', 'The Gardens by the Bay, Universal Studios Singapore on Sentosa, the iconic Merlion Park, the futuristic Marina Bay Sands, and the unique Jewel Changi Airport, Fort Canning Park, St John\'s Island and \"Professional guides will be provided as part of the tour\"\r\n', '20000.00', '13000.00', '26000.00', '6000.00', 'https://d2rdhxfof4qmbb.cloudfront.net/wp-content/uploads/20180221131008/iStock-627935066-1024x684.jpg', 'Marina Bay Sands Singapore', 'https://vulcanpost.com/wp-content/uploads/2023/07/marina-bay-sands-renovated-suite-review-001.jpg', '\"5 star hotel in Singapore\" luxurious accommodation, the iconic SkyPark with a famous Infinity Pool and observation deck, a wide range of celebrity-chef restaurants, high-end shopping at The Shoppes, a large-scale casino, a theatre hosting Broadway shows, a museum, and extensive convention and exhibition facilities. Guests can also enjoy wellness services like yoga and spa treatments, fitness centers, and 24-hour room service and free wifi\r\n \r\n'),
(46, 'China', 'Beijing', 'The historical Great Wall, the Forbidden City in Beijing, Li River in Guilin, the unique landscape of Zhangjiajie National Forest Park, the bund and \"Professional guides will be provided as part of the tour\"\r\n', '32000.00', '16000.00', '36000.00', '9000.00', 'https://cdn.create.vista.com/api/media/small/117741372/stock-photo-chinese-classical-architecture', 'The Temple House Hotel China', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/488847242.jpg?k=588084a0bfa7b97d91ae2bf9aa9d2d40ff87c4149d90e503a74824c3576f4974&o=&hp=1', '\"5 star hotel in China\" The Temple House, a luxury hotel in Chengdu, China, offers a blend of contemporary design and historic architecture with features like a spa, indoor pool, fitness center, and dining options, alongside 100 guest rooms and suites and 42 serviced residences. It\'s located in the vibrant Taikoo Li area, built on the grounds of the ancient Daci Temple, and provides wellness services and event spaces. Provides complimentary in-room WiFi. '),
(47, 'Japan', 'Tokyo', 'Senso-ji Temple, Meiji Jingu Shrine, Imperial Palace, Shibuya Crossing, Akihabara, Harajuku, Ueno Park, Tokyo Skytree, Mount Fuji and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '24000.00', '13000.00', '27000.00', '8000.00', 'https://media.cnn.com/api/v1/images/stellar/prod/220922155226-japan-tourism-lifting-covid-restrictions.jpg?c=original', 'HOTEL THE MITSUI KYOTO, a Luxury Collection Hotel & Spa', 'https://travel.rakuten.com/contents/sites/contents/files/styles/max_1300x1300/public/2023-05/hotel-the-mitsui_3.jpg?itok=7Ok081hI', '\"5 star hotel in japan\" private onsen (natural hot spring) and onsen suites with private outdoor onsen, a thermal spring area, a spa with treatments, multiple dining options including Italian (Forni) and innovative French-Japanese (Toki) cuisine, a bar overlooking the garden, and a gym for fitness. The hotel is also located adjacent to the historic Nijo Castle and offers luxurious accommodation in a refined, traditional Japanese setting and free wifi'),
(48, 'Italy', 'Rome', 'The Colosseum, The Roman Forum, The Vatican Museums and the Sistine Chapel, St. Peter\'s Basilica, The Trevi Fountain, The Pantheon, The Spanish Steps and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '23000.00', '14000.00', '30000.00', '8000.00', 'https://media.timeout.com/images/106223289/750/562/image.jpg', 'Europa Palace hotel, Italy', 'https://grand-europa-palace.sorrento-hotels-info.com/data/Photos/OriginalPhoto/12813/1281326/1281326413/grand-hotel-europa-palace-sorrento-photo-3.JPEG', '\"5 Star hotel in Italy\" The \"Europa Palace\" hotel is not a single establishment; features vary significantly by location. The Europa Palace Hotel in Sanremo, Italy, offers a spa, fitness center, private beach, and multiple restaurants. In contrast, the Europa Palace Hotel, Italy, provides air-conditioned rooms with balconies, a restaurant, bar, and conference facilities. There is also The Europa Hotel in Belfast, Northern Ireland, a large, luxurious hotel with 272 bedrooms, a bistro, and a piano bar lounge and free wifi, outdoor pools'),
(49, 'USA', 'California', 'Alcatraz Island, Universal Studios Hollywood, Amusement & Theme Parks, San Diego Zoo, Griffith Observatory, Disneyland Park, The Getty Center, Golden Gate Bridge and \"Professional guides will be provided as part of the tour\"', '34000.00', '22000.00', '40000.00', '10000.00', 'https://www.westernunion.com/blogs-staticassets/R25-07.05.0-161/media/Travel_Spotlight_USA_02.jpg', 'Longfellow Hotel, USA', 'https://www.mainetravelmaven.com/wp-content/uploads/2024/07/IMG_7354.jpeg', '\"5 Star hotel in USA\" rooms with a focus on wellness and comfort, a full-service spa with sleep programs, complimentary bikes, a fitness center with various equipment, and a luxury car service for exploring the city. The hotel also offers dining options like the Twinflower Cafe and Five of Clubs bar, and amenities such as valet parking, EV charging stations, and meeting rooms and free wifi '),
(50, 'Australia', 'Sydney and Melbourne', 'Sydney Opera House, the Sydney Harbour Bridge, Bondi Beach, The Rocks, Federation Square, the Royal Botanic Gardens, Queen Victoria Market, the laneways and arcades and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '26000.00', '14500.00', '31500.00', '8000.00', 'https://assets.bwbx.io/images/users/iqjWHBFdfxIU/iZDshdZpXIHI/v0/-1x-1.webp', 'The Louise, Australia', 'https://fivestaraustralia.com/wp-content/uploads/2024/02/The-Louise-Barossa-Valley-Luxury-Accommodation-Baillie-Lodges-Best-Luxury-Hotels-Australia1-1.jpg', '15 luxury suites with private terraces and fireplaces, an award-winning on-site restaurant, Appellation, offering regional cuisine, complimentary cooked-to-order breakfast, a gym, spa, and a wet-edge lap pool. The property also provides services like free WiFi, free bike hire, laundry, a tour desk, and an electric vehicle charging station. '),
(51, 'Brazil', 'Brasilia', 'Catedral Metropolitana, Architectural Buildings, Pontao do Lago Sul, Memorial JK, Parque da Cidade Sarah Kubitschek, Congresso Nacional, Torre de Televisao and \"Professional guides will be provided as part of the tour\"\r\n', '24300.00', '14500.00', '28800.00', '9500.00', 'https://soulbrasil.com/wp-content/uploads/2020/12/brazil-4809011_1280.jpg', 'Sheraton Grand Rio Hotel & Resort, Brazil', 'https://cache.marriott.com/content/dam/marriott-renditions/RIOSI/riosi-suite-3656-hor-clsc.jpg?output-quality=70&interpolation=progressive-bilinear&downsize=1300px:*', '\"5 Star hotel in Brazil\" 538 rooms and suites with ocean views, beachfront access, multiple pools, a full-service spa, and various dining options, including Italian cuisine at Bene and other bars and restaurants. Guests can also enjoy a fitness center, tennis courts, and a Sheraton Club Lounge, with amenities like free in-room WiFi, airport transfers, and pet-friendly services available.'),
(52, 'India', 'Mumbai', 'The Taj Mahal, The Amber Fort, The Golden Temple, Kaziranga National Park, Red Fort, Ajanta Caves, Khajuraho Temples, Mysore and \"Professional guides will be provided as part of the tour\"', '20000.00', '15000.00', '25000.00', '10000.00', 'https://www.travelandleisure.com/thmb/wdUcyBQyQ0wUVs4wLahp0iWgZhc=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/taj-mahal-agra-india-TAJ0217-9eab8f20d11d4391901867ed1ce222b8.jpg', 'The Taj Mahal Palace, Mumbai', 'https://travellermade.com/wp-content/uploads/2012/07/Room-Taj-Club-City-View-Room.jpg', '\"5 Star hotel in India\" luxury rooms and suites with period art and elegant furnishings, multiple dining options including fine Indian and Chinese cuisine, wellness services such as a spa and gym, an outdoor swimming pool, personalized butler service, and multiple meeting and banquet halls, all within a 5-star, heritage hotel located near the Gateway of India overlooking the Arabian Sea'),
(53, 'United Kingdom', 'London', 'Buckingham Palace, Tower Bridge, Hyde Park Near London, Tower of London, Westminster Abbey, Big Ben. Iconic Clock Tower, Churchill War Rooms. Imperial War Museum, Kensington Palace and \"Professional guides will be provided as part of the tour\"\r\n', '26700.00', '16300.00', '34000.00', '10500.00', 'https://www.planetware.com/photos-large/ENG/uk-best-places-london.jpg', 'The Royal Horseguards Hotel & One Whitehall Place, London', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/159202848.jpg?k=f6f2fa07c4c7544cc19eaaffc573e39065004b7e7db328db02ad39c56f3ab7ea&o=&hp=1', 'various room and suite types, multiple dining options including the One Twenty One Two Restaurant and Equus Bar, a health club and fitness facilities, and several event and meeting spaces suitable for conferences and weddings. Guests can also enjoy a prime London location near Charing Cross and Trafalgar Square, free Wi-Fi, 24-hour room service, and concierge services.'),
(54, 'Russia', 'Moscow', 'Red Square, Peterhof Palace, Bolshoi Theatre, The Kremlin, Hermitage Museum, KizhiIsland, Lake Baikal and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '31900.00', '18800.00', '37600.00', '11500.00', 'https://www.advantour.com/img/russia/images/index.jpg', 'Grand Hotel Europe, Russia', 'https://s.inyourpocket.com/gallery/752.jpg', '\"5 star hotel in Russia\" deluxe guest rooms and suites with Caspian Sea views, two restaurants, a nightclub, a fitness center and spa with indoor and outdoor pools, meeting and conference rooms, and services like concierge, currency exchange, and business facilities. It is a first-class luxury hotel known for its blend of contemporary and traditional architecture, located near business and government offices. '),
(55, 'Maldives', 'Male City', 'The capital city of MalÃ©, National Museum, Grand Friday Mosque, Maafushi Island, and Hulhumale for its serene artificial beaches, Rainbow Reef and \"Professional guides will be provided as part of the tour\"\r\n', '29750.00', '17400.00', '33600.00', '11000.00', 'https://www.travelanddestinations.com/wp-content/uploads/2021/11/Maldives-islands-and-resorts.jpg', 'Furaveri Maldives', 'https://images.trvl-media.com/lodging/13000000/12810000/12809200/12809109/15675534.jpg?impolicy=resizecrop&rw=575&rh=575&ra=fill', 'Furaveri Maldives is a 5-star tropical resort in the Raa Atoll, featuring overwater and beach villas, a private beach, a lush garden, a house reef for snorkeling, multiple dining options, and an outdoor swimming pool. The resort offers extensive amenities, including a Furaveri Spa, a fitness center, kids\' club, tennis court, and various water sports. Guests can enjoy diverse cuisines at the main restaurant, casual drinks at the bar, and unique experiences like night shark feeding'),
(56, 'UAE', 'Abu Dhabi', 'The world\'s tallest building, the Burj Khalifa, the stunning Sheikh Zayed Grand Mosque in Abu Dhabi, the man-made Palm Jumeirah island in Dubai, Dubai Mall, Miracle Garden, the Dubai Fountain and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '25600.00', '15400.00', '29800.00', '8000.00', 'https://admin.expatica.com/ae/wp-content/uploads/sites/15/2019/11/united-arab-emirates-1536x1024.jpg', 'W Abu Dhabi - Yas Island', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/481768323.jpg?k=782ca58b1fa4435306a21ca0efcca5b576c4edfdd8fbfcdd918034368ad34c14&o=&hp=1', '\"5 star hotel in UAE\" luxurious rooms with track and marina views, dining and nightlife options like the Garage restaurant and WET Deck adults-only pool, a state-of-the-art FIT gym, and the AWAY Spa. The hotel offers family amenities including a Kids Zone and the SUN Deck rooftop pool, and its iconic architecture is a highlight. It\'s ideally located for exploring Yas Island\'s theme parks like Ferrari World, and the hotel also provides free parking.'),
(57, 'Switzerland', 'Bern', 'Matterhorn, The Rhine Falls, Aletsch Glacier, Creux du Van, Jungfraujoch, Zermatt and the Matterhorn, majestic mountains, Hike up the Matterhorn and \"Professional guides will be provided as part of the tour\"\r\n\r\n', '28950.00', '16300.00', '35000.00', '7900.00', 'https://www.signatureluxurytravel.com.au/wp-content/uploads/2024/06/AdobeStock_694896726.jpg', 'Hotel Reine Victoria', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/76335195.jpg?k=e07f86a8587c70e6f6919032794c097d260c1de671100aa75947e1ac42bde2ac&o=&hp=1', 'Art Nouveau design, complimentary amenities like a free breakfast buffet, and proximity to outdoor activities such as skiing and hiking. Guests can enjoy on-site spa services and a bar, access to a pool at the adjacent Ovaverva centre, and various other conveniences like free WiFi, a terrace, and room service. '),
(58, 'Malaysia', 'Kuala Lumpur and Putrajaya', 'Malacca, Penang, The Perhentian Islands, Cameron Highlands, Tioman, Taman Negara, Coral Beach, Batu caves, Petronas Twin Towers, langkawi sky Bridge and \"Professional guides will be provided as part of the tour\"\r\n', '20800.00', '14500.00', '26980.00', '6700.00', 'https://www.eyeonasia.gov.sg/images/asean-countries/Malaysia%20snapshot%20cover%20iso.jpg', 'Mandarin Oriental, Kuala Lumpur', 'https://dynamic-media-cdn.tripadvisor.com/media/photo-o/2d/92/21/f6/deluxe-twin-tower-view.jpg?w=900&h=-1&s=1', '\"5 star hotel in Malaysia\" luxurious guest rooms and suites with views of the KLCC park or city skyline, an award-winning spa with a wide range of treatments, diverse dining options, a state-of-the-art fitness center, and a stunning outdoor swimming pool overlooking the park. The hotel also boasts exceptional meeting and event facilities and is known for its personalized service and connection to the Petronas Towers. '),
(59, 'France', 'Paris', 'Eiffel Tower, Louvre Museum, CathÃ©drale Notre-Dame de Paris, MusÃ©e d\'Orsay, Arc de Triomphe, Luxembourg Gardens, Basilique du Sacre-Coeur de Montmartre, Disneyland Paris and \"Professional guides will be provided as part of the tour\"', '36000.00', '17000.00', '40000.00', '7000.00', 'https://www.golanguedoc.com/images/848/famous-places-france.jpg', 'Hilton Paris Opera hotel', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/490788414.jpg?k=883de2eab39a2c32b7083cdde720f8d4becabbd1d1876565b2c123cf110a88ba&o=&hp=1', '\"5 Star hotel in France\" 19th-century architecture, free high-speed Wi-Fi, a fitness center, multiple dining options including a bar, and a grand lobby known as Le Grand Salon. Additional amenities include a Clefs d\'Or concierge service, 24-hour business and room service, meeting facilities, and a central location near major attractions like the Galeries Lafayette and the Louvre.'),
(60, 'Iceland ', 'Reykjavik', 'Blue Lagoon geothermal spa, the iconic Golden Circle route featuring Ãžingvellir National Park, Gullfoss waterfall, and the Geysir geothermal area, the black sand beaches and basalt columns of Reynisfjara near the village of VÃ­k; the dramatic landscapes of VatnajÃ¶kull National Park and \"Professional guides will be provided as part of the tour\"', '28000.00', '14000.00', '33000.00', '6000.00', 'https://images.travelandleisureasia.com/wp-content/uploads/sites/3/2024/02/12190030/Kirkjufell.jpg', 'The Retreat at Blue Lagoon Iceland', 'https://elitevoyage.com/wp-content/uploads/2022/02/The-Retreat-at-Blue-Lagoon-02-scaled.jpg', '\"5 star hotel in Iceland\" a 60-suite hotel, a subterranean Retreat Spa, and the Michelin-starred Moss Restaurant. It offers access to a private Retreat Lagoon, gourmet breakfast, morning yoga, and unlimited entry to the main Blue Lagoon and its associated ritual.'),
(61, 'Netherlands', 'Amsterdam', 'Anne Frank House, Van Gogh Museum, Rijksmuseum, Keukenhof, Red Light District, The Jordaan, Zaanse Schans, Vondelpark and \"Professional guides will be provided as part of the tour\"', '37000.00', '18000.00', '45000.00', '9000.00', 'https://cdn.mappr.co/wp-content/uploads/2023/07/amsterdam-canals.jpeg', 'Radisson Blu Hotel, Amsterdam City Center', 'https://cf.bstatic.com/xdata/images/hotel/max1024x768/485556589.jpg?k=e763fe701edded1c93b9a359096414755999b48899e9084dcafa2df4df5e21d3&o=&hp=1', '\"5 star hotel in \"part of the \"upper upscale\" Radisson Blu brand, the hotel is expected to offer a high level of quality and guest experience, including amenities like an Executive Lounge, in-room dining, and sophisticated public spaces.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `email` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`) VALUES
(1, 'admin', '$2y$10$r6DCqVqgD4au/xuDmyemA.QkFTbxjR50l.ccFMMtkMyLzjqIsWNW2', 'admin', 'admin@gmail.com'),
(2, 'suhi', '$2y$10$LeErbDMGNMJnjllqbSoBb.8Rcx4aS2nCY1lOseuTpO0CFCeHyn8Am', 'customer', 'suhi@gmail.com'),
(3, 'ravi', '$2y$10$rVcMrRDpsS1zW17OX5tisOwyfphJj3fTZcPl8OI294FGqhU69v7q6', 'customer', 'ravi@gmail.com'),
(4, 'kanishka', '$2y$10$RLL.3Fk9z.0T6SzRDwKgv.fZChBGOB1q4czD/fc/KsPrZ1xGjuLTW', 'customer', 'kanishka@gmail.com'),
(5, 'zara', '$2y$10$P8v33LLTmdba5uTEi7dmh.bCSLR/MGxBtTJsEKrYVVT/DJKDTMN9W', 'customer', 'zara@gmail.com'),
(6, 'yathu', '$2y$10$BShQbruG.vgaVr/tviffn.Pge4SkWNM144w1h0roa./bZTO17EigG', 'customer', 'yathu@gmail.com'),
(7, 'reena', '$2y$10$12z/WFf7GAI2z8qsw2FQHOKNArN.j.iMV5RzDz.Gd0h/FX44/niZO', 'customer', 'reena@gmail.com'),
(8, 'Risha', '$2y$10$3di9swQ3anVSkO0/j3EIzuPD1yyDsOiEXDIjBe5Ti.u.eOKMTBFum', 'customer', 'risha@gmail.com');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_tour_fk` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`),
  ADD CONSTRAINT `bookings_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
