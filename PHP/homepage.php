<?php 
session_start();
// echo "Sanika";

// echo $_SESSION['user_email'];
// exit();

// Check if the user is logged in
if (!isset($_SESSION['user_email'])) {
    header("Location: index.php"); // Redirect to login page if not logged in
    exit();
}

// // Logout logic
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php"); // Redirect to login page after logout
    exit();
}
?>  

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Page</title>
    
    <style>
      .main-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  
  /* background-color: #f8f8f8; */
  border-bottom: 1px solid #ddd;
  position: relative;
}

/* Logo Styles */
.logo {
  font-size: 1.5rem;
  font-weight: bold;
}


/* Navigation Styles */
.main-nav{
   /* background-color:red; */
   width: 50%;
   display:flex;
   justify-content:center;

}

.main-nav a {
  margin: 0 1rem;
  text-decoration: none;
  color: #333;
  font-weight: 500;
 
}

.main-nav a:hover {
  color: #ff0000;
}

/* Profile Container */
.profile-container {
  position: relative;
  display: inline-block;
}

/* Profile Image Styles */
.profile-image {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  overflow: hidden;
  cursor: pointer;
  transition: transform 0.2s;
  border: 2px solid #fff;
  box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
}

.profile-image:hover {
  transform: scale(1.1);
}

.profile-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  
}

/* Dropdown Menu */
.dropdown-menu {
  display: none;
  position: absolute;
  right: 0;
  top: 100%;
  background-color: white;
  min-width: 160px;
  box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
  border-radius: 4px;
  z-index: 1;
  padding: 0.5rem 0;
}

.profile-container:hover .dropdown-menu {
  display: block;
}

/* User Greeting */
.user-greeting {
  padding: 0.5rem 1rem;
  color: white;
  font-size: 0.9rem;
  border-bottom: 1px solid #eee;
  margin-bottom: 0.25rem;
}

/* Logout Button */
.logout-btn {
  color:blue;
  /* width: 100px;
  padding: 0.5rem 1rem;
  background: none;
  border: none;
  text-align: left;
  cursor: pointer;
  color: #333;
  font-weight: 500; */
}

.logout_btn{
  width: 100px;
  padding: 0.5rem 1rem;
  background: none;
  border: none;
  text-align: left;
  cursor: pointer;
  color: white;
  font-weight: 500;
  transition: 0.2s;
  /* background-color:yellow; */
}

.logout_btn:hover {
  transform: scale(1.1);
  /* background-color:rgb(51, 239, 9); */
  color: #ff0000;
}

.slider-container {
  position: relative;
  width: 100vw;
  height: 100vh;
}

.overlay-header {
  position: fixed;
  /* position: absolute; */
  top: 0;
  left: 0;
  width: 100%;
  height: 11%;
  padding: 1rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #E8EAF6;
  /* opacity: 0.8; */
  transition: opacity 0.3s ease;
  z-index: 20;
}

.overlay-header:hover {
  opacity: 1;
}

.overlay-header .logo {
  opacity: 1;
  display: flex;
  align-items: center;
  font-size: 1.5rem;
  font-weight: bold;
  color: white;
  text-shadow: 1px 1px 3px rgba(0, 0, 0);
}

.logo-icon {
  opacity: 1;
  width: 50px;
  height: 50px;
  margin-right: 10px;
  padding-bottom:5px;
}

.logo-word{
 padding-bottom:10px;
color:green;
font-size:30px;
}

.overlay-header .main-nav a {
  opacity: 1;
  padding-top:10px;
  font-size:20px;
  margin: 0 1rem;
  text-decoration: none;
  color: black;
  font-weight: 500;
  text-shadow: 1px 1px 2px rgba(0, 0, 0);
  transition: 0.2s;
}

.overlay-header .main-nav a:hover {
  transform: scale(1.1);
}

.overlay-header .profile-image {
  opacity: 1;
  width: 40px;
  height: 40px;
  border: 2px solid rgba(255, 255, 255);
}

.overlay-header .dropdown-menu {
  opacity: 1;
  background-color: rgba(0, 0, 0);
}



/* Images Holder */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  overflow-x: hidden;
}

.slider-container {
  position: relative;
  width: 100vw;
  height: 100vh;
}

.image-container {
  width: 100%;
  height: 100%;
}

.image-container img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  position: absolute;
  top: 0;
  left: 0;
  opacity: 0;
  transition: opacity 1s ease;
}

.image-container img.active {
  opacity: 1;
}

.slider-button {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background-color: rgba(0, 0, 0, 0.5);
  color: white;
  border: none;
  padding: 20px 25px;
  border-radius: 50%;
  cursor: pointer;
  font-size: 24px;
  transition: all 0.3s ease;
  z-index: 10;
}

.slider-button:hover {
  background-color: rgba(0, 0, 0, 0.8);
  transform: translateY(-50%) scale(1.1);
}

.prev-button {
  left: 30px;
}

.next-button {
  right: 30px;
}

/* New Content Section Styles */
.content-section {
  width: 100%;
  height: 600px;
  background-color: #f8f8f8;
  padding: 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
}

.content-section h2 {
  font-size: 2.5rem;
  margin-bottom: 20px;
  color: #333;
}

.content-section p {
  font-size: 1.2rem;
  color: #666;
  max-width: 800px;
  line-height: 1.6;
}
    </style>
    <link rel="stylesheet" href="../CSS/homepage.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    
</head>

<body>

 <div class="slider-container" id="home">
        <!-- Header Inside Image Container -->
        <header class="main-header overlay-header">
            <div class="logo">
                <img src="../images/w4.png" alt="Site Logo" class="logo-icon">
               <p class="logo-word">AgriSpark</p>
            </div>
            
            <nav class="main-nav">
                <a href="#home">Home</a>
                <a href="#Fruits">Schemes</a>
               <a href="#Vegitables">Special Farmers</a>
                <a href="#aboutUs">About Us</a>
            </nav>
            
            <div class="profile-container">
                <div class="profile-image">
                    <img src="../images/logout.png" alt="Profile Picture">
                </div>
                <div class="dropdown-menu">
                    <div class="user-greeting">Welcome, <?php echo $_SESSION['username']; ?>!</div>
                    <button onclick="window.location.href='?logout=true'" class="logout_btn">Log Out</button>
                </div>
            </div>
        </header>
        
        <div class="image-container">
            <img src="../images/f10.jpg" alt="Slide 1" class="active">
            <img src="../images/f11.jpg" alt="Slide 2">
            <img src="../images/f15.jpg" alt="Slide 3">
        </div>
        
        <button class="slider-button prev-button">&lt;</button>
        <button class="slider-button next-button">&gt;</button>
    </div>

    <!-- <header id="home">
        <nav class="navbar">
            <a href="#" class="logo">AgreeSpark</a> -->
            <!-- <p>Lighting the way of farmers</p> -->
            <!-- <div>
                <p><a href="#home" class="navbarElement">Home</a></p>
                <p><a href="#Fruits" class="navbarElement">Schemes</a></p>
                <p><a href="#Vegitables" class="navbarElement">Special Farmers</a></p>
                <p><a href="#aboutUs" class="navbarElement">About Us</a></p>
                <div class="sidebar"><img src="/images/logout.png">
                  <div class="drop_down">
                    <ul>
                    <li><span>Welcome, <?php echo $_SESSION['username']; ?>!</span></li>
                    <li><button onclick="window.location.href='?logout=true'" class="logout-btn">Logout</button></li>
                    </ul>
                  </div>
                </div> -->
                <!-- <span>Welcome, <?php echo $_SESSION['username']; ?>!</span>
                <button onclick="window.location.href='?logout=true'" class="logout-btn">Logout</button> -->
            <!-- </div>
        </nav>
    </header> -->


                <!-- <span>Welcome, <?php echo $_SESSION['username']; ?>!</span>
                <button onclick="window.location.href='?logout=true'" class="logout-btn">Logout</button> -->
            <!-- </div> -->
      

    <!-- Swiper Slider -->
    <!-- <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="../images/f10.jpg" alt="Image 1"></div>
            <div class="swiper-slide"><img src="../images/f11.jpg" alt="Image 2"></div>
            <div class="swiper-slide"><img src="../images/f15.jpg" alt="Image 3"></div>
        </div> -->

        <!-- Pagination and Navigation Buttons -->
        <!-- <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <p class="he">sanikajkhjkh</p>
    </div> -->
 
    <div class="classHolder" id="Fruits">
        <div class="card">
            <img src="../schemeimg/i1.jpg" alt>
            <h2> Farmer welfare and support program </h2><br>
            <ul>
                <li>
                    <a href="https://agriwelfare.gov.in/">National farmer welfare funds:</a>
                    <p>A fund dedicated to improving farmers' living standards and promoting rural development.</p>
                </li>
                <br><br>
                <li>
                    <a href="https://www.manage.gov.in/">Agricultural Extension Services :</a>
                    <p>Program designed to help farmers improve crop productivity by providing technical advice, 
                      new farming methods, and updates on government policies.</p>
                </li>
                <br><br>
                <li>
                    <a href="https://financialservices.gov.in/beta/en/nabard-act">National Bank for Agricultural and Rural <br>&nbsp;&nbsp; Development</a>
                    <p>Provides financial support, loans, and subsidies for agricultural projects and rural development.</p>
                </li>
            </ul>
        </div>

        <div class="card">
            <img src="../schemeimg/i3.jpeg" alt>
            <h2> Land and irrigation support </h2><br>
            <ol>
                <li><a href="https://pmksy.gov.in/">Pradhan Mantri Krishi Sinchan Yojana</a>
                    <p>focuses on irrigation and the improvement of water use efficiency for agriculture. It aims to provide irrigation to every farm.</p>
                </li>
                <br>
                <li><a href="https://cadwm.gov.in/">Command Area Development and Water <br>&nbsp;&nbsp; Management Program </a>
                    <p>Improves water use efficiency and helps in increasing the area under irrigation</p>
                </li>
                <br>
                <li><a href="https://mahabhunakasha.mahabhumi.gov.in/27/index.jsp">Land Records Digitization</a>
                    <p>Government efforts to digitize land records to ensure farmers can avail of various subsidies and loans smoothly.</p>
                </li>
            </ol>
        </div>

        <div class="card">
            <img src="../schemeimg/i2.jpg" alt>
            <h2> Marketing and selling support </h2><br>
            <ol>
                <li><a href="https://agriwelfare.gov.in/">National Agricultural Market (eNAM)</a>
                    <p>A digital platform aimed at linking all APMC (Agricultural Produce Market Committee) mandies across India for improved price discovery and transparency in transactions.</p>
                </li>
                <br>
                <li><a href="https://agriwelfare.gov.in/">Minimum support Price</a>
                    <p>Government intervention to purchase crops at a fixed price if the market price falls below the MSP to protect farmers' income.</p>
                </li>
                <br>
                <li><a href="https://agriwelfare.gov.in/">Kisan Mandis</a>
                    <p>Establishment of new mandis or direct selling points where farmers can sell their products directly to consumers or retailers, or minimizing the role of intermediaries</p>
                </li>
            </ol>
        </div>

        <div class="card">
            <img src="../schemeimg/i4.jpg" alt>
            <h2> Financial Assistance and credit </h2><br>
            <ul>
                <li><a href="https://agriwelfare.gov.in/">Kisan Credit Cards(KCC)</a>
                    <p>Provides short term loans to farmers for the purchase of seeds, fertilizers, and equipment at lower interest rates.</p>
                </li>
                <br>
                <li><a href="https://agriwelfare.gov.in/">Interest Subsidy on Crop Loans</a>
                    <p>Government offers an interest subsidy of up to 3% for farmers who repay loans on time</p>
                </li>
                <br>
                <li><a href="https://agriwelfare.gov.in/">Farmer's Insurance Schemes</a>
                    <p>Government schemes like the Pradhan Mantri Phasal Bima Yojana (PMFBY) provide crop insurance to help farmers.
                       <!-- recover losses due to natural calamities, pest attacks, or diseases -->
                      </p>
                </li><br>
                <li><a href="https://agriwelfare.gov.in/">MUDRA Scheme for Farmers</a>
                    <p>Provides financial support to farmers, particularly in rural areas, to help with farming activities.
                       <!-- especially for small-scale entrepreneurs and agricultural businesses. -->
                      </p>
                </li>
            </ul>
        </div>
        <div class="card">
        <img src="../schemeimg/i5" alt>
        <h2> Documents can access </h2><br>
        <ol>
          <li><a href="https://www.farmercertificate.in">Bhoomi Praman Patra
              (Farmer
              Certificate)</a>
            <p>The legal documents we provide along with verification: Farmer
              Certificate ( Bhoomi Praman Patra)</p></li>
          <br>
          <li><a href="https://freesearchigrservice.maharashtra.gov.in/">Sale
              Deed of land.</a>
            <p>A sale deed is a crucial legal document that formalizes the
              transfer of ownership of property from the seller to the buyer.
            </p></li>
          <br>
          <li><a href="https://mahabhumi.gov.in/mahabhumilink">Jamabandi OR Saat
              Baara Utara 7/12 </a>
            <p>The 7/12 extract (Satbara Utara) is an official land record
              document maintained by the Revenue Department of
              Maharashtra.</p></li>
        </ol>
        <!-- <input type="button" value="Shop now"> -->
      </div>

      <div class="card">
        <img src="../schemeimg/i6" alt>
        <h2> Special focus schemes for specific farmer group </h2><br>
        <ol>
          <li><a href="https://agriwelfare.gov.in/">Schemes for Women Farmers
            </a>
            <p>Programs like Mahila Kisan Sashaktikaran Pariyajana (MKSP), which
              focus on empowering women farmers by offering training and
              financial support.</p></li>
          <br>
          <li><a href="https://agriwelfare.gov.in/">Schemes for Small and
              Marginal Farmers</a>
            <p>Many Schemes, including subsidies, credits, and grants, are
              specifically designed for small-scale farmers, who are the
              backbone of rural economies.</p></li>
          <br>
          <li><a href="https://agriwelfare.gov.in/">Tribal Farmers Welfare
              Schemes</a>
            <p>Special programs and financial incentives designed to uplift
              tribal communities engaged in farming.
              <!-- offering them subsidies and
              skill-building apportunities. -->
            </p></li><br>
          <li><a href="https://agriwelfare.gov.in/">Schemes for Dairy
              Farmers</a>
            <p>National Dairy Development Board(NDDB) and other programs promote
              dairy farming and provide training, financial support, and market
              linkages.</p></li>
        </ol>
        <!-- <input type="button" value="Shop now"> -->
      </div>
    </div>

    <div class="bagroundTwo">
       <h1>  Special Farmers Using Modern Techniques</h1>
      <p> Organic farmers reject synthetic fertilizers and pesticides. They use compost, green manure, and biological pest control to protect crops and improve soil. </p>
      <img src="../schemeimg/backgrond2" alt>
    </div>

    <div class="secondCardHolder" id="Vegitables">
      <div class="secondcard">
        <img src="../images/baba.jpeg" alt>
        <br>
        <h2>Santosh Kotpalliwar(kumbhari)</h2>
        <br>
        <p>Santosh Kotpalliwar is appreciated for adopting advanced farming
          techniques, especially in organic farming and integrated farming
          systems.
          <br>
          He promotes mixed farming — combining crops with animal husbandry to
          improve farm income. <br><br>

          Uses organic pest control methods made from locally available
          materials, reducing dependence on chemical pesticides. <br><br>

          Applies drip irrigation and water conservation techniques effectively,
          which is crucial in the semi-arid Vidarbha region. <br><br>

          Actively works on soil health management, using organic compost and
          bio-fertilizers. <br><br>
          know more about him : <a href="#Vegitables">Santosh Kotpalliwar</a>

        </p><br><br><br>
        know more about him :
        <a href="https://manavata.org/palekar/">Mr.Subhash Palekar</a>

      </div>
      <div class="secondcard">
        <img src="../SFarmers/f2.jpg" alt>
        <br>
        <h2>Popatrao Pawar (Hiware Bazar, Ahmednagar)</h2>
        <br>
        <p>He is a farmer, sarpanch of Hiware Bazar panchayat in Ahmednagar
          district of Maharashtra.
          Pawar also serves as the Executive Director of Maharashtra state
          government’s Model Village programme. In 2020, Pawar Popatrao Bhaguji
          was awarded Padma Bhushan for his
          contribution in the field of social work.</p>
        <br>
          Transformed a drought-prone village into a water-rich, prosperous
            farming model. <br><br>
          Promoted watershed management and community farming.<br><br>
          Hiware Bazar is now a national model for rural development.
        <br><br>
        know more about him:
        <a
          href="https://en.wikipedia.org/wiki/Popatrao_Baguji_Pawar">Mr.Popatrao
          Pawar</a>
      </div>
      <div class="secondcard">
        <img src="../SFarmers/f1.jpg" alt>
        <br>
        <h2>Subhash Palekar (Amravati)</h2>
        <br><br>
        <p>Krishi ka Rishi’ is the title farming communities across the country
          have bestowed on Subhash Palekar. This agriculturist is the creator of
          the ‘Zero Budget Natural Farming’ model, a method that has been
          creating waves in the farming community in India.
          <br><br><br>
          
            Father of Zero Budget Natural Farming (ZBNF).<br><br>
            Promoted chemical-free farming and natural methods using cow dung and urine. <br><br>
            His method is now followed nationwide.

        </p><br><br><br>
        know more about him :
        <a href="https://manavata.org/palekar/">Mr.Subhash Palekar</a>

      </div>

      <div class="secondcard">
        <img src="../SFarmers/f44.jpg" alt>
        <br>
        <h2>Dnyaneshwar Bodke (Pune)</h2>
        <br><br>
        <p>Mr.Dnyaneshwar Bodke, who is its chief volunteer also. The club
          started with 11 farmers in Maharashtra cultivating about 153 hectares
          of land & set up as on 15 August 2004. It was conceptualised by
          National Bank for Agriculture and Rural Development (NABARD) and ATMA
          (Agriculture Technology Management Agency). </p>
        <br><br>
        Founder of Abhinav Farmers Club. <br><br>

        Revolutionized peri-urban agriculture and organic vegetable farming.
        <br><br>

        Helped farmers market directly to consumers. <br><br><br>
        know more about him :
        <a href="https://www.abhinavfarmers.club">Dnyaneshwar Bodke</a>
      </div>
      <div class="secondcard">
        <img src="../SFarmers/f3.jpg" alt>
        <br>
        <h2>Vilas Shinde (Nashik)</h2>
        <br><br>
        <p>Vilas Shinde is the Chairman and Managing Director of Sahyadri Farms,
          a leading farmer-owned agri-enterprise in India. Sahyadri Farms is
          known for its work in ensuring sustainable farming practices and
          providing safe, high-quality food to consumers. </p>
        <br>
        
           Founder of Sahyadri Farmers Producer Company (FPC).<br><br>
          Helped thousands of farmers export fruits and vegetables globally. <br><br>
          Focuses on sustainable farming and fair pricing.
        <br><br><br><br>
        know more about him : <a href="https://www.sahyadrifarms.com/">Vilas
          Shinde </a>
      </div>
      <div class="secondcard">
        <img src="../SFarmers/f6" alt>
        <br>
        <h2>Sanjay Sathe (Nashik)</h2>
        <br><br>
        <p>
          The farmer from Nashik, who had sent his onion sale earnings to the
          Prime Minister's Office (PMO) to highlight low returns, has alleged
          that the district authorities wrongly described his produce as of
          "low quality". Sanjay Sathe, from Nashik district of Maharashtra, on
          Monday wrote a letter to the prime minister's office in which he said
          the authorities prepared a report about his onion produce without any
          inquiry and that it was "false".

        </p><br>
        Developed an innovative tool to prevent crop damage from animals and
        birds.
        <br><br>
        Gained attention when he auctioned onions to highlight farmers’ plight.
        <br><br>
        know more about him : <a
          href="https://www.ndtv.com/india-news/nashik-farmer-sanjay-sathe-who-sent-earnings-to-pm-narendra-modi-refutes-report-on-quality-of-onions-1964242">Sanjay
          Sathe</a>

      </div>



    </div>

    <footer class="footer" id="aboutUs">
        <div class="footerTop">
            <div class="footerCard1">
                <h3>About Us !!</h3>
                <p>At AgriSpark, our mission is to empower farmers with technology-driven solutions that enhance productivity,
                  knowledge, and sustainability. <br>We understand the challenges that farmers face daily—from market access—and we 
                  are here to bridge the gap between traditional farming <br> and modern innovation.</p>
              </div>
              <br><br><br>
            <div class="footerCard2">
                <h3>Founded with a vision to revolutionize Indian agriculture, AgriSpark is a <br> platform where farmers can &nbsp;:</h3>
                <ul>
                    <li>Access the latest farming techniques and crop management tips</li><br>
                    <li>Connect with agricultural experts and fellow farmers</li><br>
                    <li>Explore government schemes, subsidies, and financial support</li><br>
                </ul>
            </div>
            <br><br><br>
            <div class="footerCard3">
                <h3>Feel free to Contact us !!!</h3>
                <p>If you have any query, suggetions, submit your phone number or email, and we will contact you!</p>
                <br><br>
                <input type="text">
                <button>submit</button>
                
            </div>
        </div>

        <br><br><br><br>

        <div class="footerBottom">
            <span><b>Together, let's spark a brighter future for agriculture.....!</b></span>
            <div>
                <img src="../images/logo (1).png" alt>
                <img src="../images/instagram (1).png" alt>
                <img src="../images/facebook (1).png" alt>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script>
    function initSwiper() {
      var swiper = Swiper('.mySwiper', {
        slidesPerView: 1,
        spaceBetween: 10,
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
        },
        pagination: {
          el: '.swiper-pagination',
          clickable: true,
        }
      });
    }

    // Call the function to initialize
    initSwiper();

      // setTimeout(Swiper(), 2000);

        var swiper = new Swiper('.mySwiper', {
            slidesPerView: 1,
            spaceBetween: 10,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
  const images = document.querySelectorAll('.image-container img');
  const prevButton = document.querySelector('.prev-button');
  const nextButton = document.querySelector('.next-button');
  let currentIndex = 0;
  let slideInterval;

  // Show first image initially
  images[currentIndex].classList.add('active');

  function showImage(index) {
    images.forEach(img => img.classList.remove('active'));
    images[index].classList.add('active');
  }

  function nextSlide() {
    currentIndex = (currentIndex + 1) % images.length;
    showImage(currentIndex);
  }

  function prevSlide() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    showImage(currentIndex);
  }

  function startSlider() {
    slideInterval = setInterval(nextSlide, 5000); // 5 seconds
  }

  function stopSlider() {
    clearInterval(slideInterval);
  }

  // Start auto-sliding
  startSlider();

  // Button controls
  prevButton.addEventListener('click', function () {
    prevSlide();
    resetSliderTimer();
  });

  nextButton.addEventListener('click', function () {
    nextSlide();
    resetSliderTimer();
  });

  function resetSliderTimer() {
    stopSlider();
    startSlider();
  }

  // Keyboard navigation
  document.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') {
      prevSlide();
      resetSliderTimer();
    } else if (e.key === 'ArrowRight') {
      nextSlide();
      resetSliderTimer();
    }
  });

  // Touch swipe support
  let touchStartX = 0;
  let touchEndX = 0;

  document.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
    stopSlider();
  }, false);

  document.addEventListener('touchend', (e) => {
    touchEndX = e.changedTouches[0].screenX;
    handleSwipe();
    resetSliderTimer();
  }, false);

  function handleSwipe() {
    if (touchEndX < touchStartX - 50) {
      nextSlide();
    }
    if (touchEndX > touchStartX + 50) {
      prevSlide();
    }
  }

  // Pause on hover (optional)
  const slider = document.querySelector('.slider-container');
  slider.addEventListener('mouseenter', stopSlider);
  slider.addEventListener('mouseleave', startSlider);
});
    </script>

</body>

</html>
