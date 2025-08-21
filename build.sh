#!/bin/bash

# Build script for Password Reset Challenge

set -e

echo "Building Password Reset Challenge..."

# Build the Docker image
docker build -t password-reset .

echo "Build completed successfully!"
echo ""
echo "To run the challenge:"
echo "   docker-compose up -d"
echo ""
echo "Access the challenge at: http://localhost"
echo ""
echo "To run with a custom flag:"
echo "   FLAG='flag{custom_flag}' docker-compose up -d"
echo ""
echo "To stop the challenge:"
echo "   docker-compose down"
