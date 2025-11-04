from flask import Flask, jsonify
import mysql.connector

app = Flask(__name__)

# MySQL config
db = mysql.connector.connect(
    host="localhost",
    user="amir",
    password="amir",
    database="simple_web"
)

@app.route("/api/users", methods=["GET"])
def get_users():
    cursor = db.cursor(dictionary=True)
    if cursor:
        try:
            cursor.execute("SELECT name from users")
            users = cursor.fetchall()
            cursor.close()
            return jsonify(users)
        except Exception as e:
            return jsonify({"error": str(e)}), 500
    else:
        return jsonify({"error": "Failed to create cursor"}), 500

if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=True)
