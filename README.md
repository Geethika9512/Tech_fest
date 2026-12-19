\# TechFest - Event Management Website



A web-based technical fest management system developed using PHP, MySQL, HTML, CSS and JavaScript.



\## Features

\- Participant registration

\- Demo payment simulation

\- Ticket generation and download

\- Admin login and dashboard

\- Event information, agenda, speakers and venue details



\## Technologies Used

\- HTML, CSS, JavaScript

\- PHP

\- MySQL

\- XAMPP



\## System Architecture



```text

+-------------------------------+

|       PRESENTATION LAYER      |

|   HTML + CSS + JavaScript     |

+---------------+---------------+

&#x20;               |

&#x20;               v

+-------------------------------+

|       APPLICATION LAYER       |

|              PHP              |

| Registration | Login          |

| Demo Payment | Ticket         |

| Admin Dashboard               |

+---------------+---------------+

&#x20;               |

&#x20;               v

+-------------------------------+

|          DATA LAYER            |

|             MySQL              |

|          techfest\_db            |

|       users | admins | pay     |

+-------------------------------+

```



\## Participant Workflow



```text

Registration

&#x20;    |

&#x20;    v

Save Participant Details

&#x20;    |

&#x20;    v

Pending Status

&#x20;    |

&#x20;    v

Demo Payment Simulation

&#x20;    |

&#x20;    v

Save Demo Payment Record

&#x20;    |

&#x20;    v

Confirm Registration

&#x20;    |

&#x20;    v

Generate Ticket

&#x20;    |

&#x20;    v

Download Ticket

```



\## Admin Workflow



```text

Admin Login

&#x20;    |

&#x20;    v

Verify Credentials

&#x20;    |

&#x20;    v

Create Session

&#x20;    |

&#x20;    v

Admin Dashboard

&#x20;    |

&#x20;    v

View Participant Records

```



\## Database Structure



Database: `techfest\_db`



\- \*\*users:\*\* Stores participant details and registration status.

\- \*\*admins:\*\* Stores administrator account details.

\- \*\*pay:\*\* Stores demo payment records.



Database setup file: `database/database.sql`



\## Installation



1\. Install XAMPP.

2\. Start Apache and MySQL.

3\. Place the project inside `C:\\xampp\\htdocs\\`.

4\. Import `database/database.sql` through phpMyAdmin.

5\. Copy `connection.example.php` to `connection.php`.

6\. Configure your local MySQL credentials.

7\. Open `http://localhost/techfest/`.



\## Important Notes



\- Payment is simulated for demonstration purposes only.

\- No real money is transferred.

\- Never upload database credentials or private participant records to GitHub.

\- Create secure administrator credentials before deployment.



\## Future Enhancements

\- Real payment gateway integration

\- Email notifications

\- Improved admin authentication



\## License

For educational purposes.



