# Use lightweight Python
FROM python:3.11-slim

# Set work directory
WORKDIR /app

# Install dependencies
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copy project files
COPY . .

# Ensure permissions for users.json and error.log
RUN touch users.json error.log && chmod 666 users.json error.log

# Expose port for Flask
EXPOSE 5000

# Run app
CMD ["python", "main.py"]
