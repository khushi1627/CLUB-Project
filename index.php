<?php
// Start session at the very top
session_start();
include("./conn.php"); // DB connection

// ================== FETCH CLUBS ==================
$clubsResult = $conn->query("SELECT * FROM clubs");


// ================== FETCH EVENTS ==================
$today = date('Y-m-d');
$eventsResult = $conn->query("SELECT * FROM events WHERE event_date >= '$today' ORDER BY event_date ASC LIMIT 4");

// ================== FETCH FACULTY ==================
$facultyResult = $conn->query("SELECT * FROM faculty");

// ================== USER SESSION ==================
$loggedIn = isset($_SESSION['user']);
$userName = $loggedIn ? $_SESSION['user']['name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyCollege Website</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<body class="bg-gray-100">

<!-- ================== NAVBAR ================== -->
<header class="bg-white shadow">
  <div class="container mx-auto flex justify-between items-center p-4">
    <!-- Logo -->
    <div class="text-2xl font-bold text-blue-600 flex gap-2">
      <img src="img/logo.png" alt="logo" class="h-10">
      <a href="#" class="mt-1">ClubSync</a>
    </div>

    <!-- Desktop Menu -->
    <nav class="hidden md:flex space-x-6">
      <a href="#Home" class="text-gray-700 hover:text-blue-600">Home</a>
      <a href="#About" class="text-gray-700 hover:text-blue-600">About</a>
      <a href="#Clubs" class="text-gray-700 hover:text-blue-600">Clubs</a>
      <a href="#Faculty" class="text-gray-700 hover:text-blue-600">Faculty</a>
      <a href="#Events" class="text-gray-700 hover:text-blue-600">Events</a>
      <a href="#Contact" class="text-gray-700 hover:text-blue-600">Contact</a>
    </nav>

    <!-- Login/Register -->
    <div class="hidden md:flex space-x-4">
      <?php if ($loggedIn) { ?>
        <span class="text-gray-700">👋 Hello, <?php echo $userName; ?></span>
        <a href="logout.php" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Logout</a>
      <?php } else { ?>
        <a href="login.php" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Login</a>
        <a href="register.php" class="px-4 py-2 border border-blue-600 text-blue-600 rounded hover:bg-blue-50">Register</a>
      <?php } ?>
    </div>

    <!-- Mobile Hamburger -->
    <div class="md:hidden">
      <button id="menu-btn" class="focus:outline-none">
        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
    <nav class="flex flex-col p-4 space-y-2">
      <a href="#" class="text-gray-700 hover:text-blue-600">Home</a>
      <a href="#" class="text-gray-700 hover:text-blue-600">About</a>
      <a href="#" class="text-gray-700 hover:text-blue-600">Clubs</a>
      <a href="#" class="text-gray-700 hover:text-blue-600">Faculty</a>
      <a href="#" class="text-gray-700 hover:text-blue-600">Events</a>
      <a href="#" class="text-gray-700 hover:text-blue-600">Contact</a>
      <div class="flex flex-col mt-2 space-y-2">
        <?php if ($loggedIn) { ?>
          <span class="text-gray-700 text-center">👋 Hello, <?php echo $userName; ?></span>
          <a href="logout.php" class="px-4 py-2 bg-red-600 text-white rounded text-center hover:bg-red-700">Logout</a>
        <?php } else { ?>
          <a href="login.php" class="px-4 py-2 bg-blue-600 text-white rounded text-center hover:bg-blue-700">Login</a>
          <a href="register.php" class="px-4 py-2 border border-blue-600 text-blue-600 rounded text-center hover:bg-blue-50">Register</a>
        <?php } ?>
      </div>
    </nav>
  </div>
</header>

<!-- ================== HERO ================== -->
<section class="relative bg-cover bg-center h-screen" id="Home" style="background-image: url('img/hero.png');">
  <div class="absolute inset-0 bg-blue-900 bg-opacity-70"></div>
  <div class="relative z-10 flex flex-col items-center justify-center h-full text-center text-white px-6">
    <h1 class="text-4xl md:text-6xl font-bold mb-4">
      Empowering Students, <span class="text-yellow-400">Connecting Clubs</span>
    </h1>
    <p class="max-w-2xl text-lg md:text-xl mb-8">
      Join a vibrant community where students discover their passions, build lasting connections, and create unforgettable experiences.
    </p>
    <a href="#Clubs" class="bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-semibold px-6 py-3 rounded-lg shadow-lg">
      Explore Clubs →
    </a>
  </div>
</section>

<!-- ================== ABOUT ================== -->
<section class="bg-[#f8f3eb] py-16" id="About">
  <div class="container mx-auto px-6 md:px-12 grid md:grid-cols-2 gap-12 items-center">
    <!-- Left -->
    <div class="text-center md:text-left">
      <h2 class="text-4xl font-serif text-gray-900 mb-6">About Us</h2>
      <div class="flex justify-center md:justify-start mb-6">
        <img src="img/logo.png" alt="Club Logo" class="w-40 h-40 object-contain">
      </div>
      <p class="italic text-lg text-gray-700 mb-6">
        “Clubs bring students together, inspire creativity, and create memories that last a lifetime.”
      </p>
      <h3 class="text-2xl font-semibold text-gray-900 mb-4">Who We Are</h3>
      <p class="text-gray-700 leading-relaxed">
        Our College Club Management System is a vibrant platform designed to support student clubs and organizations. 
        We aim to provide a space where students can collaborate, share ideas, and build leadership skills while 
        pursuing their passions. 
        <br><br>
        Through events, workshops, and activities, we bring together students from different backgrounds to 
        learn, grow, and celebrate diversity.
      </p>
    </div>

    <!-- Right -->
    <div class="grid grid-cols-2 gap-4">
      <img src="./img/clubsEvents/Dj Party.png" class="rounded-lg shadow-md object-cover h-full w-full">
      <img src="./img/clubsEvents/cultural.png" class="rounded-lg shadow-md object-cover h-full w-full">
      <img src="./img/clubsEvents/sports.png" class="rounded-lg shadow-md object-cover h-full w-full">
      <img src="./img/clubsEvents/art.png" class="rounded-lg shadow-md object-cover h-full w-full">
    </div>
  </div>
</section>

<!-- ================== CLUBS ================== -->
<section class="bg-gray-50 py-12" id="Clubs">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-bold text-blue-900">Discover Your Passion</h2>
      <p class="text-gray-600 mt-2">Join one of our diverse clubs and connect with like-minded students.</p>
    </div>

    <!-- Clubs Grid Preview -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
      <?php
      $previewClubsQuery = "SELECT * FROM clubs LIMIT 4";
      $clubsResult = $conn->query($previewClubsQuery);

      if ($clubsResult && $clubsResult->num_rows > 0) {
        while ($club = $clubsResult->fetch_assoc()) { ?>
          <div class="bg-white shadow-md rounded-2xl overflow-hidden hover:shadow-xl transition">
            <img src="uploads/clubs/<?php echo htmlspecialchars($club['image']); ?>" 
                 alt="<?php echo htmlspecialchars($club['club_name']); ?>" 
                 class="h-40 w-full object-cover cursor-pointer"
                 onclick="openClubImageModal(this.src)">
            <div class="p-5">
              <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">
                <?php echo htmlspecialchars($club['category']); ?>
              </span>
              <h3 class="mt-3 text-lg font-semibold"><?php echo htmlspecialchars($club['club_name']); ?></h3>
              <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($club['description']); ?></p>
              <p class="text-blue-600 text-sm mt-3"><?php echo (int)$club['members_count']; ?>+ Members</p>
              <a href="club-details.php?id=<?php echo (int)$club['id']; ?>" 
                 class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-blue-700 hover:underline">
                Explore Club →
              </a>
            </div>
          </div>
      <?php }
      } else { ?>
        <p class="col-span-4 text-center text-gray-600">No clubs available.</p>
      <?php } ?>
    </div>

    <!-- View All Clubs Button -->
    <div class="text-center mt-10">
      <button id="openClubs" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700">
        View All Clubs
      </button>
    </div>
  </div>
</section>

<!-- ================== FULLSCREEN CLUBS MODAL ================== -->
<div id="clubsModal" class="fixed inset-0 bg-white z-50 transform translate-y-full transition-transform duration-300 overflow-y-auto">
  <div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-blue-900">All Clubs</h2>
      <button id="closeClubs" class="text-gray-600 hover:text-gray-900 text-3xl font-bold">&times;</button>
    </div>

    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
      <?php
      $allClubsQuery = "SELECT * FROM clubs ORDER BY club_name ASC";
      $allClubsResult = $conn->query($allClubsQuery);

      if ($allClubsResult && $allClubsResult->num_rows > 0) {
        while ($club = $allClubsResult->fetch_assoc()) { ?>
          <div class="bg-white shadow-md rounded-2xl overflow-hidden hover:shadow-xl transition">
            <img src="uploads/clubs/<?php echo htmlspecialchars($club['image']); ?>" 
                 alt="<?php echo htmlspecialchars($club['club_name']); ?>" 
                 class="h-40 w-full object-cover cursor-pointer"
                 onclick="openClubImageModal(this.src)">
            <div class="p-5">
              <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">
                <?php echo htmlspecialchars($club['category']); ?>
              </span>
              <h3 class="mt-3 text-lg font-semibold"><?php echo htmlspecialchars($club['club_name']); ?></h3>
              <p class="text-sm text-gray-600 mt-2"><?php echo htmlspecialchars($club['description']); ?></p>
              <p class="text-blue-600 text-sm mt-3"><?php echo (int)$club['members_count']; ?>+ Members</p>
              <a href="club-details.php?id=<?php echo (int)$club['id']; ?>" 
                 class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-blue-700 hover:underline">
                Explore Club →
              </a>
            </div>
          </div>
      <?php }
      } else { ?>
        <p class="col-span-4 text-center text-gray-600">No clubs found.</p>
      <?php } ?>
    </div>
  </div>
</div>

<!-- ================== CLUB IMAGE MODAL ================== -->
<div id="clubImageModal" class="fixed inset-0 bg-black bg-opacity-80 z-50 hidden items-center justify-center p-4">
  <span class="absolute top-4 right-6 text-white text-4xl cursor-pointer" onclick="closeClubImageModal()">&times;</span>
  <img id="clubModalImage" src="" class="max-h-full max-w-full rounded-xl shadow-lg">
</div>

<script>
// Open club image modal
function openClubImageModal(src) {
  const modal = document.getElementById('clubImageModal');
  const modalImg = document.getElementById('clubModalImage');
  modalImg.src = src;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

// Close club image modal
function closeClubImageModal() {
  const modal = document.getElementById('clubImageModal');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}
</script>


<!-- ================== JS FOR CLUBS MODAL ================== -->
<script>
const openClubsBtn = document.getElementById('openClubs');
const closeClubsBtn = document.getElementById('closeClubs');
const clubsModal = document.getElementById('clubsModal');

// Open modal
openClubsBtn.addEventListener('click', () => {
  clubsModal.classList.remove('translate-y-full');
  clubsModal.classList.add('translate-y-0');
});

// Close modal
closeClubsBtn.addEventListener('click', () => {
  clubsModal.classList.remove('translate-y-0');
  clubsModal.classList.add('translate-y-full');
});

// Close modal by clicking outside content
clubsModal.addEventListener('click', (e) => {
  if (e.target === clubsModal) {
    clubsModal.classList.remove('translate-y-0');
    clubsModal.classList.add('translate-y-full');
  }
});
</script>



<!-- ================== FACULTY ================== -->
<section class="bg-[#f8f3eb] py-12" id="Faculty">
  <div class="max-w-7xl mx-auto px-6">
    <!-- Heading -->
    <div class="text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-bold text-blue-900">Meet Our Faculty</h2>
    </div>

    <!-- Swiper Container -->
    <div class="swiper faculty-swiper">
      <div class="swiper-wrapper">
        <?php
        if ($facultyResult && $facultyResult->num_rows > 0) {
          while ($faculty = $facultyResult->fetch_assoc()) { ?>
            <div class="swiper-slide">
              <div class="bg-white shadow-md rounded-2xl p-5 text-center">
                <img src="./uploads/faculty/<?php echo $faculty['profile_image']; ?>"
                  alt="<?php echo $faculty['name']; ?>"
                  class="h-32 w-32 object-cover rounded-full mx-auto border-4 border-blue-200">
                <h3 class="mt-4 text-lg font-semibold text-gray-800">
                  <?php echo $faculty['name']; ?>
                </h3>
                <p class="text-sm text-blue-600">
                  <?php echo $faculty['designation']; ?>
                </p>
                <p class="text-sm text-gray-600">
                  <?php echo $faculty['department']; ?>
                </p>
                <p class="text-xs text-gray-500 mt-2">
                  <?php echo $faculty['email']; ?>
                </p>
              </div>
            </div>
        <?php }
        } else { ?>
          <div class="swiper-slide">
            <p class="text-center text-gray-600">No faculty available.</p>
          </div>
        <?php } ?>
      </div>

      <!-- Swiper Navigation Arrows -->
      <div class="swiper-button-next text-blue-600"></div>
      <div class="swiper-button-prev text-blue-600"></div>
    </div>

    <!-- Pagination Outside (Below Swiper) -->
    <div class="flex justify-center mt-8">
      <div class="swiper-pagination !relative !bottom-0"></div>
    </div>
  </div>
</section>

<!-- ================== SWIPER JS ================== -->
<script>
  var swiper = new Swiper(".faculty-swiper", {
    slidesPerView: 3,
    spaceBetween: 30,
    loop: true,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      0: { slidesPerView: 1 },
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    },
  });
</script>


<!-- ================== EVENTS ================== -->
<section class="bg-gray-50 py-12" id="Events">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-12">
      <h2 class="text-3xl md:text-4xl font-bold text-blue-900">Upcoming Events</h2>
    </div>

    <!-- Event Grid -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
      <?php
      $upcomingQuery = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 4";
      $eventsResult = $conn->query($upcomingQuery);

      if ($eventsResult && $eventsResult->num_rows > 0) {
        while ($event = $eventsResult->fetch_assoc()) { ?>
          <div class="bg-white shadow-md rounded-2xl overflow-hidden hover:shadow-xl">
            <img src="./uploads/events/<?php echo $event['image']; ?>" 
                 class="h-40 w-full object-cover cursor-pointer" 
                 onclick="openImageModal(this.src)">
            <div class="p-5">
              <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">
                <?php echo date("M d, Y", strtotime($event['event_date'])); ?>
              </span>
              <h3 class="mt-3 text-lg font-semibold"><?php echo $event['event_name']; ?></h3>
              <p class="text-sm text-gray-600 mt-2"><?php echo substr($event['description'], 0, 80) . '...'; ?></p>
              <p class="text-gray-700 text-sm mt-3">📍 <?php echo $event['venue']; ?></p>
              <a href="event-details.php?id=<?php echo $event['id']; ?>" class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-blue-700 hover:underline">View Details →</a>
            </div>
          </div>
      <?php }
      } else { ?>
        <p class="col-span-4 text-center text-gray-600">No upcoming events.</p>
      <?php } ?>
    </div>

    <!-- View All Events Button -->
    <div class="text-center mt-10">
      <button id="openEvents" class="bg-blue-600 text-white px-6 py-2 rounded-lg shadow hover:bg-blue-700">
        View All Events
      </button>
    </div>
  </div>
</section>

<!-- ================== IMAGE MODAL ================== -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-80 z-50 hidden items-center justify-center p-4">
  <span class="absolute top-4 right-6 text-white text-4xl cursor-pointer" onclick="closeImageModal()">&times;</span>
  <img id="modalImage" src="" class="max-h-full max-w-full rounded-xl shadow-lg">
</div>

<script>
// Open image modal
function openImageModal(src) {
  const modal = document.getElementById('imageModal');
  const modalImg = document.getElementById('modalImage');
  modalImg.src = src;
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}

// Close image modal
function closeImageModal() {
  const modal = document.getElementById('imageModal');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}
</script>


<!-- ================== FULLSCREEN EVENTS MODAL ================== -->
<div id="eventsModal" class="fixed inset-0 bg-white z-50 transform translate-y-full transition-transform duration-300 overflow-y-auto">
  <div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-3xl font-bold text-blue-900">All Events</h2>
      <button id="closeEvents" class="text-gray-600 hover:text-gray-900 text-3xl font-bold">&times;</button>
    </div>

    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
      <?php
      // Fetch all events
      $allEventsQuery = "SELECT * FROM events ORDER BY event_date ASC";
      $allEventsResult = $conn->query($allEventsQuery);

      if ($allEventsResult && $allEventsResult->num_rows > 0) {
        while ($event = $allEventsResult->fetch_assoc()) { ?>
          <div class="bg-white shadow-md rounded-2xl overflow-hidden hover:shadow-xl">
            <img src="./uploads/events/<?php echo $event['image']; ?>" class="h-40 w-full object-cover">
            <div class="p-5">
              <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">
                <?php echo date("M d, Y", strtotime($event['event_date'])); ?>
              </span>
              <h3 class="mt-3 text-lg font-semibold"><?php echo $event['event_name']; ?></h3>
              <p class="text-sm text-gray-600 mt-2"><?php echo substr($event['description'], 0, 80) . '...'; ?></p>
              <p class="text-gray-700 text-sm mt-3">📍 <?php echo $event['venue']; ?></p>
              <a href="event-details.php?id=<?php echo $event['id']; ?>" class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-blue-700 hover:underline">View Details →</a>
            </div>
          </div>
      <?php }
      } else { ?>
        <p class="col-span-4 text-center text-gray-600">No events found.</p>
      <?php } ?>
    </div>
  </div>
</div>

<!-- ================== JS FOR MODAL ================== -->
<script>
const openBtn = document.getElementById('openEvents');
const closeBtn = document.getElementById('closeEvents');
const modal = document.getElementById('eventsModal');

// Open modal
openBtn.addEventListener('click', () => {
  modal.classList.remove('translate-y-full');
  modal.classList.add('translate-y-0');
});

// Close modal
closeBtn.addEventListener('click', () => {
  modal.classList.remove('translate-y-0');
  modal.classList.add('translate-y-full');
});

// Close modal by clicking outside content
modal.addEventListener('click', (e) => {
  if (e.target === modal) {
    modal.classList.remove('translate-y-0');
    modal.classList.add('translate-y-full');
  }
});
</script>


<!-- ================== CONTACT ================== -->
<section class="bg-[#f8f3eb] py-16" id="Contact">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12">
    
    <!-- Contact Information -->
    <div>
      <h2 class="text-3xl font-bold text-blue-900 mb-4">Get In Touch</h2>
      <p class="text-gray-600 mb-8">
        Have questions about clubs, events, or need assistance? We're here to help you 
        make the most of your college experience.
      </p>

      <div class="space-y-6">
        <div class="flex items-start space-x-4">
          <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
            📧
          </div>
          <div>
            <h4 class="font-semibold text-gray-900">Email Us</h4>
            <p class="text-gray-600">info@clubsync.university.edu</p>
            <span class="text-sm text-gray-500">We’ll respond within 24 hours</span>
          </div>
        </div>

        <div class="flex items-start space-x-4">
          <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
            📞
          </div>
          <div>
            <h4 class="font-semibold text-gray-900">Call Us</h4>
            <p class="text-gray-600">+1 (555) 123-4567</p>
            <span class="text-sm text-gray-500">Mon-Fri, 9:00 AM - 5:00 PM</span>
          </div>
        </div>

        <div class="flex items-start space-x-4">
          <div class="bg-blue-100 text-blue-600 p-3 rounded-lg">
            📍
          </div>
          <div>
            <h4 class="font-semibold text-gray-900">Visit Us</h4>
            <p class="text-gray-600">
              123 University Avenue<br>
              Student Life Center, Room 204<br>
              City, State 12345
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div>
      <h3 class="text-2xl font-semibold text-blue-900 mb-6">Send Us a Message</h3>
      <form action="send_message.php" method="POST" class="space-y-4 bg-white shadow-lg rounded-xl p-6">
        <div>
          <label class="block text-gray-700 text-sm mb-2">Full Name *</label>
          <input type="text" name="name" required class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
        </div>
        <div>
          <label class="block text-gray-700 text-sm mb-2">Email Address *</label>
          <input type="email" name="email" required class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
        </div>
        <div>
          <label class="block text-gray-700 text-sm mb-2">Message *</label>
          <textarea name="message" rows="4" required class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-300"></textarea>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
          Send Message →
        </button>
      </form>
    </div>

  </div>
</section>

<!-- ================== FOOTER ================== -->
<footer class="bg-gray-900 text-gray-300 pt-12">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-8">
    
    <!-- About -->
    <div>
      <div class="text-2xl font-bold text-blue-600 flex gap-2">
      <img src="img/logo.png" alt="logo" class="h-10">
      <a href="#" class="mt-1">ClubSync</a>
      </div>
      <p class="text-gray-400 mb-4">
        Empowering students to discover their passions, build connections, and create 
        lasting memories through our comprehensive club management platform.
      </p>
      <div class="flex space-x-4 text-gray-400">
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-linkedin"></i></a>
      </div>
    </div>

    <!-- Quick Links -->
    <div>
      <h3 class="text-white font-bold mb-4">Quick Links</h3>
      <ul class="space-y-2">
        <li><a href="#Home" class="hover:text-white">Home</a></li>
        <li><a href="#Clubs" class="hover:text-white">Clubs</a></li>
        <li><a href="#Events" class="hover:text-white">Events</a></li>
        <li><a href="#Faculty" class="hover:text-white">Faculty</a></li>
        <li><a href="#About" class="hover:text-white">About Us</a></li>
      </ul>
    </div>

    <!-- Student Resources -->
    <div>
      <h3 class="text-white font-bold mb-4">Student Resources</h3>
      <ul class="space-y-2">
        <li><a href="#" class="hover:text-white">Club Registration</a></li>
        <li><a href="#" class="hover:text-white">Event Calendar</a></li>
        <li><a href="#" class="hover:text-white">Student Handbook</a></li>
        <li><a href="#" class="hover:text-white">Leadership Opportunities</a></li>
        <li><a href="#" class="hover:text-white">Support Center</a></li>
      </ul>
    </div>

    <!-- Contact Info -->
    <div>
      <h3 class="text-white font-bold mb-4">Contact Info</h3>
      <p class="text-gray-400">
        123 University Avenue<br>
        Student Life Center, Room 204<br>
        City, State 12345
      </p>
      <p class="text-gray-400 mt-2">
        Phone: +1 (555) 123-4567<br>
        Email: info@clubsync.university.edu
      </p>
    </div>
  </div>

  <div class="border-t border-gray-700 mt-10 py-4 text-center text-gray-500 text-sm">
    <p>&copy; <?php echo date("Y"); ?> ClubSync. All rights reserved. created by KN</p>
  </div>
</footer>


<!-- ================== SCRIPTS ================== -->
<script>
  // Mobile Menu
  const btn = document.getElementById('menu-btn');
  const menu = document.getElementById('mobile-menu');
  btn.addEventListener('click', () => {
    menu.classList.toggle('hidden');
  });
</script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  new Swiper('.faculty-swiper', {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay: { delay: 3000 },
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    breakpoints: {
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 3 }
    }
  });
</script>

</body>
</html>
