# Quote Generator API

A powerful and flexible API for generating, searching, and managing inspirational quotes. This project provides a clean, modern web interface and a RESTful API for accessing a curated collection of quotes across various categories.

## 🌟 Features

- 🎯 **Random Quote Generation**: Get a random inspirational quote with a single API call
- 🔍 **Advanced Search**: Search quotes by author, category, or keyword
- 🏷️ **Categories**: Organized quotes into meaningful categories
- 🌓 **Dark/Light Mode**: Beautiful UI with theme toggle
- 📱 **Responsive Design**: Works on all devices
- 🚀 **Fast & Lightweight**: Optimized for performance
- 🔄 **Shareable**: Easy sharing options for social media

## 💰 Pricing

### Commercial License
- **One-time Fee**: $49.99
- **Annual Renewal**: $19.99 (for updates and support)
- **Payment Methods**: PayPal, Bank Transfer

### Free Version
- Limited features available for non-commercial use
- Attribution required

## 🚀 Getting Started

### Prerequisites
- PHP 7.4+
- Web server (Apache/Nginx)
- MySQL (optional, for future versions)

### Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/yourusername/quote-generator-api.git
   ```

2. Place the files in your web server's root directory

3. Set write permissions for the `data` directory

## 🛠️ Usage

### Web Interface
Access the web interface by opening `index.php` in your browser.

### API Endpoints

- **Get Random Quote**
  ```
  GET /api.php?action=random
  ```

- **Search Quotes**
  ```
  GET /api.php?action=search&q=keyword
  ```

- **Get Quotes by Category**
  ```
  GET /api.php?action=category&name=category_name
  ```

## 📦 Project Structure

```
quote-generator-api/
├── data/               # JSON files containing quotes by category
├── font/               # Custom fonts
├── api.php            # Main API handler
├── index.php          # Web interface
├── LICENSE            # Commercial license
└── README.md          # This file
```

## 📝 License

This project is licensed under a commercial license. See the [LICENSE](LICENSE) file for details.

## ✉️ Support

For support or licensing inquiries, please contact:
- Email: help@rskworld.in
- Website: [RSK World](https://rskworld.in)

## 🤝 Contributing

Contributions are welcome! Please read our [contribution guidelines](CONTRIBUTING.md) before submitting pull requests.

## 📄 Legal

 2025 RSK World. All rights reserved.
