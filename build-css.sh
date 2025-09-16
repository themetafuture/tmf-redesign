#!/bin/bash

# Build script for Tailwind CSS
echo "Building Tailwind CSS for WordPress theme..."

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
    echo "Installing dependencies..."
    npm install
fi

# Build CSS
echo "Compiling Tailwind CSS..."
npx tailwindcss -i ./assets/css/tailwind-input.css -o ./assets/css/tailwind-output.css --minify

echo "✅ Tailwind CSS built successfully!"
echo "💡 For development with watch mode, run: npm run build-css"
echo "📁 Output file: ./assets/css/tailwind-output.css"
