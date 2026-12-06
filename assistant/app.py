
from flask import Flask, request, jsonify
from flask_cors import CORS

app = Flask(__name__)
CORS(app)


@app.route("/suggest", methods=["POST"])
def suggest_task():

    data = request.get_json()

    title = data.get("title", "").lower()
    description = data.get("description", "").lower()

    task_text = title + " " + description

    if not title.strip():
        return jsonify({
            "suggestion": "Please enter a task title."
        }), 400

    if "login" in task_text or "authentication" in task_text:
        suggestion = (
            "Start by creating the login form. "
            "Then add PHP validation and database authentication."
        )

    elif "database" in task_text or "mysql" in task_text:
        suggestion = (
            "First design the database tables. "
            "Then create the required SQL queries and test the connection."
        )

    elif "design" in task_text or "css" in task_text:
        suggestion = (
            "Start with the HTML structure. "
            "Then use CSS to improve layout, spacing and responsiveness."
        )

    elif "api" in task_text or "python" in task_text:
        suggestion = (
            "Start by understanding the API requirements. "
            "Create the endpoint, process the request and test the response."
        )

    else:
        suggestion = (
            "Break this task into smaller steps. "
            "First understand the requirements, then develop and test each part."
        )

    return jsonify({
        "suggestion": suggestion
    })


if __name__ == "__main__":
    app.run(debug=True, port=5000)
