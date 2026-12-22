console.log("Index.js Connected");

function goToUser(user) {
    if (user === "admin") {
        window.location.href = "admin%20panel/View/Page/Dashboard.php";
    } else if (user === "customer") {
        window.location.href = "Customer%20portal/View/Pages/CustomerLogin.php";
    } else if (user === "ticket checker") {
        window.location.href = "ticket%20Checker/views/pages/Login.php";
    } else if (user === "supervisor") {
        window.location.href = "supervisor/views/pages/login.php";
    } else {
        alert(user.toUpperCase() + " portal is under development by group member.");
    }
}