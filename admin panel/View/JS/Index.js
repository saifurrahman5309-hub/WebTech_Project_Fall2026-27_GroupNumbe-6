console.log("Index.js Connected");

function goToUser(user) {
    if (user === "admin") {
        window.location.href = "admin%20panel/View/Page/Dashboard.php";
    } else if (user === "customer") {
        window.location.href = "admin%20panel/View/Page/Registration.php"; 
    } else {
        alert(user.toUpperCase() + " portal is under development by group member.");
    }
}