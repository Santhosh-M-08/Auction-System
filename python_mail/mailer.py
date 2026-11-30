import smtplib
import time
import os

from email.mime.text import MIMEText

# =========================
# CONFIG
# =========================
EMAIL = os.environ.get("SMTP_EMAIL", "")

PASSWORD = os.environ.get("SMTP_PASSWORD", "")

QUEUE_FILE = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", "cron", "queue.txt"))


# =========================
# MAIN LOOP
# =========================
while True:

    try:

        if os.path.exists(QUEUE_FILE) and os.path.getsize(QUEUE_FILE) > 0:

            # READ ALL QUEUED EMAILS
            with open(QUEUE_FILE, "r", encoding="utf-8") as f:

                lines = f.readlines()

            # CLEAR FILE
            open(QUEUE_FILE, "w").close()

            if lines:

                try:

                    # OPEN SMTP CONNECTION
                    server = smtplib.SMTP(
                        "smtp.gmail.com",
                        587,
                        timeout=15
                    )

                    server.starttls()

                    server.login(
                        EMAIL,
                        PASSWORD
                    )

                    # SEND EACH EMAIL
                    for line in lines:

                        try:

                            parts = line.strip().split("|||")

                            if len(parts) != 3:
                                continue

                            to, subject, message = parts

                            msg = MIMEText(message, "html")

                            msg["Subject"] = subject

                            msg["From"] = EMAIL

                            msg["To"] = to

                            server.send_message(msg)

                        except:
                            pass

                    server.quit()

                except:
                    pass

    except:
        pass

    time.sleep(0.2)