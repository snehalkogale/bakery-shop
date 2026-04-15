

// Scroll to top function
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}
function filterMenu(category) {
    let items = document.querySelectorAll(".menu-item");

    items.forEach(item => {
        if (category === "all") {
            item.style.display = "block";
        } else {
            if (item.classList.contains(category)) {
                item.style.display = "block";
            } else {
                item.style.display = "none";
            }
        }
    });
}

function showDetails(title, description, price) {
    document.getElementById("cakeTitle").innerText = title;
    document.getElementById("cakeDescription").innerText = description;
    document.getElementById("cakePrice").innerText = price;

    let modal = new bootstrap.Modal(document.getElementById('cakeModal'));
    modal.show();
}

function showPastry(title, description, price) {
    document.getElementById("pastryTitle").innerText = title;
    document.getElementById("pastryDescription").innerText = description;
    document.getElementById("pastryPrice").innerText = price;

    let modal = new bootstrap.Modal(document.getElementById('pastryModal'));
    modal.show();
}

function showBread(title, description, price) {
    document.getElementById("breadTitle").innerText = title;
    document.getElementById("breadDescription").innerText = description;
    document.getElementById("breadPrice").innerText = price;

    let modal = new bootstrap.Modal(document.getElementById('breadModal'));
    modal.show();
}

function openImage(src) {
    document.getElementById("modalImage").src = src;
    let modal = new bootstrap.Modal(document.getElementById('imageModal'));
    modal.show();
}

var myCarousel = document.querySelector('#testimonialCarousel')
if (myCarousel) {
  new bootstrap.Carousel(myCarousel, {
    interval: 3000,
    wrap: true
  })
}

// Countdown Timer
const countdown = document.getElementById("countdown");

if (countdown) {
  const endDate = new Date();
  endDate.setHours(endDate.getHours() + 24); // 24 hours offer

  setInterval(function() {
    const now = new Date().getTime();
    const distance = endDate - now;

    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    countdown.innerHTML = hours + "h " + minutes + "m " + seconds + "s ";

    if (distance < 0) {
      countdown.innerHTML = "Offer Expired!";
    }
  }, 1000);
}

// Contact Form Validation
const form = document.getElementById("contactForm");

if (form) {
  form.addEventListener("submit", function(e) {
    e.preventDefault();

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const message = document.getElementById("message").value.trim();
    const formMessage = document.getElementById("formMessage");

    if (name === "" || email === "" || message === "") {
      formMessage.style.color = "red";
      formMessage.innerText = "Please fill all fields!";
    } else {
      formMessage.style.color = "#ffc107";
      formMessage.innerText = "Message sent successfully!";
      form.reset();
    }
  });
}

function sendToWhatsApp() {

var name = document.getElementById("name").value;
var email = document.getElementById("email").value;
var message = document.getElementById("message").value;

var phoneNumber = "9527618078";

var text = "Name: " + name + "%0a" +
           "Email: " + email + "%0a" +
           "Message: " + message;

var url = "https://wa.me/" + phoneNumber + "?text=" + text;

window.open(url, "_blank");

}
// Order Page Script
// const product = document.getElementById("product");
// const quantity = document.getElementById("quantity");
// const totalPrice = document.getElementById("totalPrice");
// const orderForm = document.getElementById("orderForm");

// if (product && quantity) {

//   function calculateTotal() {
//     const price = parseFloat(product.value);
//     const qty = parseInt(quantity.value);

//     if (!isNaN(price) && !isNaN(qty)) {
//       totalPrice.value = "₹ " + (price * qty);
//     } else {
//       totalPrice.value = "";
//     }
//   }

//   product.addEventListener("change", calculateTotal);
//   quantity.addEventListener("input", calculateTotal);
// }

// if (orderForm) {
//   orderForm.addEventListener("submit", function(e) {
//     e.preventDefault();

//     const name = document.getElementById("customerName").value.trim();
//     const message = document.getElementById("orderMessage");

//     if (name === "" || product.value === "") {
//       message.style.color = "red";
//       message.innerText = "Please fill all details!";
//     } else {
//       message.style.color = "#ffc107";
//       message.innerText = "Order Placed Successfully! 🎉";
//       orderForm.reset();
//       totalPrice.value = "";
//     }
//   });
// }

const product = document.getElementById("product");
const quantity = document.getElementById("quantity");
const totalPrice = document.getElementById("totalPrice");
const orderForm = document.getElementById("orderForm");

// Calculate total price
if (product && quantity) {

  function calculateTotal() {
    const price = parseFloat(product.value);
    const qty = parseInt(quantity.value);

    if (!isNaN(price) && !isNaN(qty)) {
      totalPrice.value = price * qty;
    } else {
      totalPrice.value = "";
    }
  }

  product.addEventListener("change", calculateTotal);
  quantity.addEventListener("input", calculateTotal);
}

// Form validation
if (orderForm) {
  orderForm.addEventListener("submit", function(e) {

    const name = document.getElementById("customerName").value.trim();
    const mobile = document.getElementById("mobileNumber").value.trim();

    if (name === "" || mobile === "" || product.value === "") {
      e.preventDefault();
      alert("Please fill all details!");
    }

  });
}


// Fade-in Animation Fix
document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(".fade-in");

    function reveal() {
        elements.forEach(function (el) {
            const position = el.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;

            if (position < windowHeight - 100) {
                el.classList.add("show");
            }
        });
    }

    window.addEventListener("scroll", reveal); 
    reveal(); // show elements on load
});