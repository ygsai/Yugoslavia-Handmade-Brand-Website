let userBox = document.querySelector(".main-header .account-box");

document.querySelector("#user-btn").onclick = () => {
  userBox.classList.toggle("active");
  navbar.classList.remove("active");
};
document.querySelector("#user-btn").onclick = () => {
    userBox.classList.toggle("active");
    navbar.classList.remove("active");
  };
  
  window.onscroll = () => {
    navbar.classList.remove("active");
    userBox.classList.remove("active");
  };
  