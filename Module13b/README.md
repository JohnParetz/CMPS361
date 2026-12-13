# PC Assist - Knowledge-Based Chatbot (Part 2)

## Project Description

PC Assist is a web-based chatbot designed to help users with common
computer problems and technical questions. The chatbot retrieves
predefined answers from a PostgreSQL database and displays them
through an interactive chat interface.

Part 2 builds upon the original application by introducing a floating
chatbot that automatically appears after a visitor has been on the
webpage for 10 seconds.

The application also includes interactive support categories that
allow users to view and select available questions directly from
the database.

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
- 8 interactive knowledge categories
- Interactive chat interface
- Case-insensitive question matching
- Welcome and fallback messages
- Suggested questions
- Typing indicator
- Clear conversation button
- Input validation and error handling
- Responsive design
- Secure database connection using prepared statements

### Part 2 Enhancements

- Computer support homepage
- Floating chatbot interface
- Chatbot initially hidden on page load
- Automatic chatbot pop-up after 10 seconds
- Close and reopen chatbot controls
- Conversation preservation when closing the chatbot
- Smooth opening and closing animations
- Interactive support category cards
- Dynamic question retrieval from PostgreSQL
- Clickable category-specific questions
- Selected category highlighting
- Scrollable question lists
- Automatic timer cancellation when manually opening the chatbot


## Installation Instructions

### 1. Requirements

- PHP 8 or newer
- PostgreSQL
- pgAdmin 4
- PDO PostgreSQL extension enabled

### 2. Database Setup

If the database from Module13a is already configured, this step
can be skipped. Part 2 uses the same database and knowledge base.

1. Open pgAdmin.
2. Create a database named `chatbot_db`.
3. Open the Query Tool for the database.
4. Execute the contents of `schema.sql`.

Create a restricted database user if it does not already exist:

```sql
CREATE USER chatbot_user WITH PASSWORD 'your_password';

GRANT CONNECT ON DATABASE chatbot_db TO chatbot_user;
GRANT USAGE ON SCHEMA public TO chatbot_user;
GRANT SELECT ON chatbot_knowledge TO chatbot_user;
```

### 3. Configure Environment Variables

Open PowerShell in the Module13b project directory and run:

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

The chatbot will automatically appear after 10 seconds.
Users can also open the chatbot by selecting a support category.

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

The original backend and database from Part 1 remain unchanged.

### Automatic Chatbot Pop-Up

The automatic pop-up is implemented in `popup.js` using the
DOMContentLoaded event and the JavaScript setTimeout() function.

```javascript
const popupTimer = setTimeout(openChat, 10000);
```

The chatbot remains hidden when the webpage first loads.
After 10 seconds, the openChat() function automatically
displays the floating chatbot.

Closing the chatbot hides the interface without deleting
the existing conversation. Users can reopen the chatbot
using the chat launcher button.

If a user selects a support category before the timer finishes,
the timer is cancelled to prevent unwanted automatic reopening.

### Application Sequence

```text
Page Loads
    |
Chatbot Remains Hidden
    |
10-Second Timer Completes
    |
Chatbot Opens Automatically
    |
Welcome Message
    |
User Submits Question
    |
PHP Queries PostgreSQL
    |
Answer Appears
```

### Interactive Support Categories

The support categories allow users to browse all available
questions without having to guess the exact wording.

The `categories.js` file sends the selected category to
`getQuestions.php`, which retrieves the corresponding
questions from PostgreSQL.

```text
User Selects Category
    |
categories.js
    |
getQuestions.php
    |
PostgreSQL Database
    |
Category Questions Displayed
    |
User Selects Question
    |
chatbot.php
    |
Answer Displayed
```

Selecting a question automatically submits it to the existing
chatbot backend.

## Security

- Prepared SQL statements help prevent SQL injection.
- Database credentials are stored in environment variables.
- A restricted database user provides read-only access.
- User input is validated before processing.
- Messages are displayed using textContent to prevent executable HTML.
- Category questions are retrieved using prepared SQL statements.
- Database errors are logged without exposing sensitive information.

## Application Testing

The following scenarios are used to test the application.

| Test | Expected Result |
|---|---|
| Initial page load | Chatbot remains hidden |
| Wait 10 seconds | Chatbot automatically appears |
| Submit known question | Correct answer is displayed |
| Submit uppercase question | Correct answer is displayed |
| Submit unknown question | Fallback response is displayed |
| Select support category | Relevant questions are displayed |
| Select category question | Question is automatically submitted |
| Switch categories | Conversation remains intact |
| Close chatbot | Chatbot is hidden |
| Reopen chatbot | Previous conversation is preserved |
| Wait after closing | Chatbot remains closed |
| Refresh webpage | Timer restarts |
| Clear conversation | Conversation resets |
| Mobile layout | Chatbot fits within the viewport |

## Application Screenshots

### Initial Homepage

![Homepage](screenshots/Homepage.png)

### Automatic Chatbot Pop-Up

![Automatic Popup](screenshots/AutomaticPopup.png)

### Interactive Support Categories

![Category Questions](screenshots/CategoryQuestions.png)

### Chatbot Conversation

![Chatbot Conversation](screenshots/ChatbotConversation.png)

### Mobile Responsiveness

![Mobile Layout](screenshots/MobileLayout.png)

## Challenges and Solutions

One challenge in Part 1 was configuring the connection between PHP
and PostgreSQL. This was resolved by enabling the PDO PostgreSQL
extension, configuring environment variables, and testing the
database connection.

Another challenge was handling different question formats.
This was resolved by converting questions to lowercase and
removing trailing punctuation before searching the database.

In Part 2, one challenge was implementing the automatic chatbot
pop-up while allowing users to close and reopen the chatbot.
This was resolved using JavaScript timers and DOM manipulation.

Another challenge was preventing the chatbot from automatically
reopening after a user manually opened and closed it. This was
resolved by cancelling the automatic timer when the chatbot opens.

Displaying category-specific questions was implemented by creating
a new PHP endpoint that retrieves questions directly from PostgreSQL.

The opening and closing animations were implemented using CSS
keyframes and JavaScript animation events.

## Contributions

John Paretzoglou:

- Frontend design and development
- PHP backend development
- PostgreSQL database configuration
- Knowledge base development
- Automatic chatbot pop-up implementation
- Floating chatbot interface
- Interactive support category implementation
- Dynamic question retrieval
- Chatbot opening and closing animations
- Application testing
- Project documentation

## Video Demonstration

### Part 1 - Original Chatbot

https://youtu.be/TWUQ_JR5Iq4

## Future Enhancements

- Keyword-based question matching
- Searchable knowledge base
- Persistent conversation history
- Light and dark mode
- Improved fallback responses
- Dynamic knowledge base statistics
- Administrative knowledge base management

## Project Status

- Part 1: Knowledge-Based Chatbot - Completed
- Part 2: Automatic Chatbot Pop-Up - Completed
