# PC Assist - Knowledge-Based Chatbot

## Project Description

PC Assist is a web-based chatbot designed to help users with common
computer problems and technical questions. The chatbot retrieves
predefined answers from a PostgreSQL database and displays them
through an interactive chat interface.

This project was developed for CMPS361.


## Technology Stack

- HTML
- CSS
- JavaScript
- PHP
- PostgreSQL
- PDO
- pgAdmin 4
- Visual Studio Code
- Postman
- GitHub

## Application Features

- 50 predefined questions and answers
- 8 knowledge categories
- Interactive chat interface
- Case-insensitive question matching
- Welcome and fallback messages
- Suggested questions
- Typing indicator
- Clear conversation button
- Input validation and error handling
- Responsive design
- Secure database connection using prepared statements

## Installation Instructions

### 1. Requirements

- PHP 8 or newer
- PostgreSQL
- pgAdmin 4
- PDO PostgreSQL extension enabled

### 2. Database Setup

1. Open pgAdmin.
2. Create a database named `chatbot_db`.
3. Open the Query Tool for the database.
4. Execute the contents of `schema.sql`.

Create a restricted database user:

```sql
CREATE USER chatbot_user WITH PASSWORD 'your_password';

GRANT CONNECT ON DATABASE chatbot_db TO chatbot_user;
GRANT USAGE ON SCHEMA public TO chatbot_user;
GRANT SELECT ON chatbot_knowledge TO chatbot_user;
```

### 3. Configure Environment Variables

Open PowerShell in the project directory and run:

```powershell
$env:DB_HOST="localhost"
$env:DB_PORT="5432"
$env:DB_NAME="chatbot_db"
$env:DB_USER="chatbot_user"
$env:DB_PASSWORD="your_password"
```

Replace `your_password` with your database user's password.

### 4. Start the Application

```powershell
php -S localhost:8000
```

Open the following URL in your browser:

http://localhost:8000

## Knowledge Base

The chatbot contains 50 questions organized into eight categories.

| Category | Questions |
|---|---:|
| Hardware | 10 |
| Performance | 8 |
| Temperature | 6 |
| Maintenance | 5 |
| Troubleshooting | 7 |
| Gaming | 5 |
| Networking | 5 |
| Security | 4 |
| Total | 50 |

### Example Questions and Answers

| Question | Answer |
|---|---|
| What is a CPU? | A CPU executes instructions and performs general computing tasks. |
| What is a GPU? | A GPU processes graphics and performs parallel computations. |
| What is RAM? | RAM temporarily stores data that your computer is actively using. |
| What is an SSD? | An SSD is a fast storage device that uses flash memory. |
| Why is my PC overheating? | Common causes include dust buildup, poor airflow, failing fans, and old thermal paste. |
| Why is my PC slow? | Check background applications, CPU usage, RAM usage, and available storage. |
| Why is my PC loud? | High temperatures, dust buildup, and high fan speeds can increase noise. |
| What is thermal paste? | Thermal paste improves heat transfer between a processor and its cooler. |
| What is undervolting? | Undervolting reduces operating voltage to potentially lower power consumption and heat. |
| How do I check CPU temperature? | You can monitor CPU temperatures using software such as HWiNFO or HWMonitor. |

All 50 questions and answers are available in [schema.sql](schema.sql).

## Application Architecture

```text
User
  |
HTML / CSS / JavaScript
  |
PHP Backend (JSON)
  |
PostgreSQL Database
```

JavaScript sends the user's question to the PHP backend using
the Fetch API. PHP searches the PostgreSQL database and returns
the matching answer in JSON format.

## Security

- Prepared SQL statements help prevent SQL injection.
- Database credentials are stored in environment variables.
- A restricted database user provides read-only access.
- User input is validated before processing.
- Messages are displayed using textContent to prevent executable HTML.

## Application Screenshots

### Chatbot Interface

![Chatbot Interface](screenshots/ChatbotInterface.png)

### Chatbot Conversation

![Chatbot Conversation](screenshots/ChatbotConversation.png)

### PostgreSQL Database

![PostgreSQL Database](screenshots/ChatbotDatabase.png)

## Challenges and Solutions

One challenge was configuring the connection between PHP and
PostgreSQL. This was resolved by enabling the PDO PostgreSQL
extension, configuring environment variables, and testing
the database connection.

Another challenge was handling different question formats.
This was resolved by converting questions to lowercase and
removing trailing punctuation before searching the database.

## Contributions

John Paretzoglou:

- Frontend design and development
- PHP backend development
- PostgreSQL database configuration
- Knowledge base development
- Application testing
- Project documentation

## Vidoe Demonstaration

https://youtu.be/TWUQ_JR5Iq4

## Future Enhancements

- Keyword-based question matching
- Searchable knowledge base
- Interactive question categories
- Conversation history
- Light and dark mode
- Improved fallback responses
- Dynamic knowledge base statistics
