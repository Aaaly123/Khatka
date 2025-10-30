const visitorBtn = document.querySelector("#visitorButton");
const hostBtn = document.querySelector("#hostButton");
const adminBtn = document.querySelector("#adminButton");
const about = document.querySelector("#about");

// Navigation
visitorBtn.addEventListener("click", () => {
  window.location.href = "signup_visitor.php";
});

hostBtn.addEventListener("click", () => {
  window.location.href = "hostLoginScreen.php";
});

adminBtn.addEventListener("click", () => {
  window.location.href = "loginScreen.php";
});

// Dark Mode Toggle
about.addEventListener("click", () => {
  window.location.href = "about.html";
});

function showContent(section) {
  const contentDiv = document.getElementById("content");
  let content = "";

  if (section === "home") {
    content = `
          <h2>Welcome to Khatka!</h2>
                <p>The premier Visitor Management System designed for residential complexes and gated communities, providing seamless and secure management of visitor access.</p>

                <div class="buttonList">
                    <button id="visitorButton"><i class="fas fa-user"></i> Visitor</button>
                    <button id="hostButton"><i class="fas fa-building"></i> Host</button>
                    <button id="adminButton"><i class="fas fa-cogs"></i> Admin</button>
                    <button id="about">What is Khatka?</button> 
                </div>`;
  } else if (section === "services") {
    content = `
        <h2>Services</h2>
        <p>We offer Robust Visitor Management System for variety of scenarios where tracking, managing, and controlling visitor access is crucial. Here are some common use cases:</p>
        <p>Residential Complexes, Corporate Offices, Educational Institutions, Healthcare Facilities, Government Buildings, Industrial Sites, Event Venues, Retail Outlets, Co-Working Spaces, Prisons and Correctional Facilities, etc</p>
      `;
  } else if (section === "about") {
    content = `
        <h2>About</h2>
        <p>Learn more about our company and our values.</p>
      `;
  } else if (section === "contact") {
    content = `
        <h2>Contact</h2>
        <p>Reach out to us via email or phone. We’d love to hear from you!</p>
      `;
  }

  contentDiv.innerHTML = content;
}

AOS.init({
  duration: 800,
  easing: "ease-in-out",
});
