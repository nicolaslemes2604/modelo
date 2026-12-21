const formLogin = document.querySelector("#formLogin");
const showPasswordCheckbox = document.querySelector("#showPassword");
const inputPassword = document.querySelector("#inputPassword");
const advise = document.querySelector("#advise");
const p = advise.querySelector("p");

showPasswordCheckbox.addEventListener("change", (e) => {
  inputPassword.type = e.target.checked ? "text" : "password";
});

formLogin.addEventListener("submit", async (e) => {
  e.preventDefault();
  const data = new FormData(formLogin);

  await fetch("http://localhost/virtus/api/users/login", {
    method: "POST",
    body: data,
  })
    .then((response) => response.json())
    .then((data) => {
      console.log(data);
      if (advise.classList.contains("d-none")) {
        advise.classList.remove("d-none");
      }
      if (data.code === 200) {
        advise.classList.remove("theme-danger");
        advise.classList.add("theme-success");
        window.location.href = "http://localhost/virtus/home";
      } else {
        advise.classList.add("theme-danger");
        advise.classList.remove("theme-success");
      }
      p.textContent = data.message;
      advise.appendChild(p);
    });
});
