from flask import Flask, jsonify, request
import mysql.connector

app = Flask(__name__)

db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="",
    database="support_db"
)

cursor = db.cursor(dictionary=True)

@app.route('/api/tickets', methods=['GET'])
def get_tickets():
    cursor.execute("SELECT * FROM tickets ORDER BY created_at DESC")
    tickets = cursor.fetchall()
    return jsonify(tickets)

@app.route('/api/tickets', methods=['POST'])
def add_ticket():
    data = request.json

    cursor.execute(
        "INSERT INTO tickets (title, description) VALUES (%s, %s)",
        (data['title'], data['description'])
    )
    db.commit()

    return {"message": "Ticket created successfully"}, 201

@app.route('/api/tickets/<int:id>', methods=['PUT'])
def update_ticket(id):
    data = request.json

    cursor.execute(
        "UPDATE tickets SET status=%s WHERE id=%s",
        (data['status'], id)
    )
    db.commit()

    return {"message": "Ticket updated successfully"}

@app.route('/api/tickets/<int:id>', methods=['DELETE'])
def delete_ticket(id):
    cursor.execute("DELETE FROM tickets WHERE id=%s", (id,))
    db.commit()

    return {"message": "Ticket deleted successfully"}


if __name__ == '__main__':
    app.run(debug=True)