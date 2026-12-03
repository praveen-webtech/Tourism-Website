<div align="center">

# 🌴 Lanka Wander

### Discover Sri Lanka. Plan Your Journey. Experience the Island.

**A multilingual Sri Lanka tourism website with an interactive map, personalised trip planning and 360° virtual experiences.**

[![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/CSS)
[![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Leaflet](https://img.shields.io/badge/Leaflet-199900?style=for-the-badge&logo=leaflet&logoColor=white)](https://leafletjs.com/)

[Explore the Repository](https://github.com/praveen-webtech/Tourism-Website)

</div>

---

## 📌 About the Project

**Lanka Wander** is a tourism and travel-planning website created to help visitors explore the beauty of Sri Lanka. It brings destination discovery, travel planning, interactive maps and virtual experiences together in one place.

Visitors can explore popular destinations, view accommodation suggestions, create an estimated itinerary based on their budget and interests, and submit their travel details through the website.

The project also includes an administration area for reviewing visitor submissions.

## ✨ Key Features

### 🗺️ Explore Sri Lanka
- Browse popular destinations across Sri Lanka.
- Explore places such as Sigiriya, Kandy, Ella, Galle, Mirissa, Yala and more.
- Discover destinations by category, including culture, nature, beaches and hill country.
- View destination information and estimated daily costs.

### 🧭 Interactive Trip Planner
- Enter a travel budget and number of days.
- Select preferred travel interests.
- Generate a suggested day-by-day travel route.
- View estimated trip costs and compare them with the selected budget.

### 🌍 Interactive Map
- Explore destinations using an interactive Sri Lanka map.
- Select map markers to view destination information.
- Switch between map and satellite views.

### 🏞️ 360° Virtual Tours
- Explore selected destinations through 360° panoramic views.
- Navigate between available virtual-tour locations.
- View destination-related video content.

### 🏨 Accommodation Suggestions
- Browse sample accommodation options.
- Filter accommodation suggestions by destination.
- Adjust the maximum price using the price filter.

### 🌐 Multilingual Interface
The website provides language options for:
- English
- Sinhala
- Tamil
- German
- French

### 📝 Visitor Details Form
Visitors can submit travel information such as:
- Name and country
- Email address
- Arrival date
- Number of travel days
- Budget
- Travel interests
- Optional message

### 🔐 Admin Area
- Admin password setup on the first visit.
- Password-protected admin login.
- View submitted visitor information.
- Export visitor records as a CSV file.
- Log out securely.

## 🛠️ Technologies Used

| Technology / Library | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Layout, styling, animations and responsive design |
| JavaScript | Interactive features and trip-planning logic |
| PHP | Visitor form processing and admin functionality |
| Leaflet.js | Interactive map |
| Pannellum | 360° panoramic virtual tours |
| OpenStreetMap tiles | Map imagery |
| Google Fonts | Typography |

## 📂 Project Structure

```text
Tourism-Website/
│
├── images/
│   ├── hero.jpg
│   ├── sig.jpg
│   ├── nuw.jpg
│   ├── ell.jpg
│   └── ... destination images
│
├── index.html          # Main tourism website
├── login.php           # Admin login and visitor dashboard
├── submit.php          # Visitor form submission handler
├── README.md           # Project documentation
└── README.txt          # Additional readme file
```

> The `data/` directory and its files are created by the PHP admin/submission functionality when needed. Keep generated visitor data private and do not upload real visitor information to a public repository.

## ⚙️ Installation & Setup

This project uses PHP for visitor submissions and the admin area. Run it through a local PHP server such as **XAMPP** or **WAMP** rather than opening `index.html` directly.

### 1. Install a local server

Install and start XAMPP or WAMP with Apache and PHP enabled.

### 2. Clone the repository

Open a terminal and run:

```bash
git clone https://github.com/praveen-webtech/Tourism-Website.git
```

### 3. Move the project into your server directory

For XAMPP, copy the `Tourism-Website` folder into:

```text
C:\xampp\htdocs\
```

### 4. Start Apache

Open the XAMPP Control Panel and start Apache.

### 5. Open the website

Visit this address in your browser:

```text
http://localhost/Tourism-Website/
```

The main website should now load.

### 6. Open the admin area

Visit:

```text
http://localhost/Tourism-Website/login.php
```

On the first visit, create an admin password using the setup form. Use a strong password and keep it private.

> **Important:** The project needs PHP to process visitor submissions and run the admin area. The interactive map and 360° viewer also load external libraries and map resources, so an internet connection is needed for those external resources.

## 🧪 Notes & Limitations

- Accommodation prices are sample/demo values and should not be treated as live booking prices.
- Trip costs are estimates. Check current travel, accommodation and activity prices before making bookings.
- The trip planner generates suggested routes from the destination, budget, duration and interest information included in the project. It does not connect to a live travel-booking service.
- Visitor submissions are stored by the PHP application on the server. Protect the generated data directory and do not publish personal visitor information.
- The website loads some libraries, fonts, map tiles and panoramic resources from external services.

## 🎯 Project Objectives

- Present Sri Lanka's tourism destinations through a modern website.
- Make destination discovery easier for local and international visitors.
- Demonstrate interactive web design and frontend development.
- Practise PHP form handling and basic admin functionality.
- Explore map integration and 360° virtual-tour technology.
- Provide a multilingual user experience.

## 🚀 Future Improvements

Possible future enhancements include:
- Live hotel and accommodation availability.
- Real-time weather information.
- More destinations and 360° panoramic content.
- Improved accessibility and multilingual content.
- A database-backed visitor management system.
- Online booking integration.

## 👨‍💻 Developer

**Praveen**  
Multimedia & Web Technology Student

- GitHub: [@praveen-webtech](https://github.com/praveen-webtech)
- Project Repository: [Tourism-Website](https://github.com/praveen-webtech/Tourism-Website)
- Live Demo: [Demo](https://praveen-webtech.github.io/Tourism-Website/)

---

<div align="center">

**Made with ❤️ to showcase the beauty of Sri Lanka 🇱🇰**

⭐ If you find this project interesting, consider giving the repository a star!

</div>
