
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Assistant - DevConnect</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <a href="../assistant/index.php" class="project-btn">
    Task Assistant
</a>
</head>

<body>

<div class="container">

    <h1>DevConnect Task Assistant</h1>

    <p>Get suggestions to complete your development tasks.</p>

    <div class="form-container">

        <form id="assistantForm">

            <label>Task Title</label>

            <input
                type="text"
                id="taskTitle"
                placeholder="Example: Create Login Page"
                required
            >

            <label>Task Description</label>

            <textarea
                id="taskDescription"
                placeholder="Describe your task..."
                rows="5"
            ></textarea>

            <button type="submit">Get Suggestion</button>

        </form>

        <div id="result" style="margin-top: 20px;"></div>

        <br>

        <a href="../dashboard/index.php" class="back-btn">
            Back to Dashboard
        </a>

    </div>

</div>


<script>

document.getElementById("assistantForm").addEventListener("submit", async function(event) {

    event.preventDefault();

    const title = document.getElementById("taskTitle").value;
    const description = document.getElementById("taskDescription").value;

    const result = document.getElementById("result");

    result.textContent = "Generating suggestion...";

    try {

        const response = await fetch("http://127.0.0.1:5000/suggest", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                title: title,
                description: description
            })

        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.suggestion || "Something went wrong.");
        }

        result.innerHTML = "";

        const heading = document.createElement("h3");
        heading.textContent = "Task Suggestion";

        const paragraph = document.createElement("p");
        paragraph.textContent = data.suggestion;

        result.appendChild(heading);
        result.appendChild(paragraph);

    } catch (error) {

        result.textContent = "Error: " + error.message;

    }

});

</script>

</body>
</html>
