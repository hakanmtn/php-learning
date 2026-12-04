# PHP Learning

My practice code and lesson notes from the [PHP Basics course](https://master.dev/courses/php/), plus a support ticket app built after the course.

## Projects

| Project | What it covers |
| --- | --- |
| [Crypto Masters](cryptomasters/) | Reads form input, fetches cryptocurrency rates from an external API, and exposes a JSON endpoint. |
| [Frontend Museum](frontendmuseum/) | Renders an exhibit list and detail pages on the server using SQLite and shared PHP templates. |
| [Support Tickets](support-tickets/) | Lists tickets, opens a ticket by ID, and saves new tickets from a form. Uses SQLite prepared statements for ticket lookups and inserts. |

## Run Support Tickets locally

From the repository root, run the following with PHP and the `SQLite3` extension available.

```sh
cd support-tickets
php -S localhost:4001
```

Open [http://localhost:4001](http://localhost:4001). The app includes a sample database at `support-tickets/data/tickets.db`. Use **New Ticket** to add a record, then open it from the list.

## Lesson notes

The [notes directory](notes/) contains lesson summaries and code examples.
