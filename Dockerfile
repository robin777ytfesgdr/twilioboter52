# Use official Python 3.11 image
FROM python:3.11-slim

# Set working directory
WORKDIR /app

# Copy requirements and install dependencies
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copy bot script and users.json
COPY bot.py .
COPY users.json .

# Ensure proper file permissions
RUN chmod 644 users.json

# Set environment variable for timezone (optional)
ENV TZ=UTC

# Set bot to run in foreground
CMD ["python", "bot.py"]
