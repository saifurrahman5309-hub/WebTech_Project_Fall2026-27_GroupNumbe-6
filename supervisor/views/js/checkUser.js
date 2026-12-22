function checkUser()
{
    let username = document.getElementById("username").value;
    let response = document.getElementById("userresponse");
    let xhttp = new XMLHttpRequest();

    response.innerHTML = "";
    xhttp.onreadystatechange = function(){
        if (document.getElementById("username").value != username)
        {
            return;
        }
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Unable to check username. Please try again.";
        }
    };

    xhttp.open("POST", "../../controller/RegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.setRequestHeader("X-CSRF-Token", document.getElementById("csrf").value);
    xhttp.send("checkUser=1&username=" + encodeURIComponent(username));
}
