function getExplanation() {
    // Get the user-entered topic
    var topic = document.getElementById("topicInput").value;

    // Send the topic to the PHP script using an AJAX request
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "aipage.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            // Display the response from the PHP script in the "explanation" div
            document.getElementById("explanation").textContent = xhr.responseText;
        }
    };
    xhr.send("topic=" + encodeURIComponent(topic));
}
