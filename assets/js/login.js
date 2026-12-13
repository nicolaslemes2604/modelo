const formLogin = document.querySelector("#form--login");

formLogin.addEventListener("submit", async (e) => {
  e.preventDefault();

  let response = await fetch("http://localhost/virtus/api/users/", {
    method: "POST",
    body: new FormData(formLogin),
  });
  let msg = await response;
  console.log(msg);
});
