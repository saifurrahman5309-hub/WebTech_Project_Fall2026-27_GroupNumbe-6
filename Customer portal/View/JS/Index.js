console.log("Index.js Connected");

function goToUser(user) {
    if (user === "admin") {
        window.location.href = "View/Pages/Dashboard.php";
    } else if (user === "customer") {
        window.location.href = "View/Pages/CustomerLogin.php";
    } else {
        alert(user.toUpperCase() + " portal is under development by group member.");
    }
}