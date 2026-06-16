# 🇳🇵 Nepal Tourism AI

<p align="center">
  <strong>AI-Powered Travel Discovery, Planning & Marketplace Platform for Nepal</strong>
</p>

<p align="center">
  Discover destinations • Plan trips • Find hotels • Book treks • Connect with local businesses
</p>

---

## 🚀 Overview

**Nepal Tourism AI** is a modern AI-powered tourism platform designed specifically for Nepal. The platform helps travelers discover destinations, generate personalized itineraries, find accommodations, explore trekking routes, connect with local businesses, and receive real-time travel assistance through an intelligent AI chatbot.

The system combines:

- 🤖 Retrieval-Augmented Generation (RAG)
- 🗺️ AI Trip Planning
- 🏔️ Trek Recommendation Engine
- 🏨 Multi-Vendor Marketplace
- 📈 Tourism Business Analytics
- 💰 Advertisement & Lead Marketplace
- 🌍 Multi-language Support

The goal is to become Nepal's largest digital tourism ecosystem connecting travelers, hotels, homestays, guides, trekking agencies, restaurants, transportation providers, and tourism businesses.

---

# ✨ Core Features

---

## 🤖 AI Travel Assistant

An intelligent tourism assistant capable of answering travel-related questions using a custom tourism knowledge base.

### Capabilities

- Destination recommendations
- Hotel suggestions
- Trek recommendations
- Transportation guidance
- Budget planning
- Weather information
- Permit requirements
- Travel regulations
- Local cultural information
- Emergency travel information

### Example Questions

```text
What are the best places to visit in Pokhara?

Suggest a 5-day itinerary for Nepal.

What permits are required for Annapurna Base Camp Trek?

Find budget hotels near Lakeside Pokhara.
```

---

## 🧠 Advanced RAG System

The chatbot uses a Retrieval-Augmented Generation architecture.

### Knowledge Sources

- Tourism websites
- Government tourism data
- Trek information
- Hotel listings
- Restaurant listings
- Travel guides
- Uploaded PDF documents
- DOCX files
- CSV datasets
- Excel files
- Images with OCR

### Retrieval Pipeline

```text
User Query
     │
     ▼
Query Expansion
     │
     ▼
Vector Search
     │
     ▼
Full Text Search
     │
     ▼
Hybrid Ranking
     │
     ▼
Cross Encoder Reranking
     │
     ▼
LLM Response Generation
```

### AI Features

- Semantic Search
- Hybrid Search
- Query Expansion
- HyDE Retrieval
- Context Compression
- Cross Encoder Reranking
- Conversation Memory

---

# 🗺️ AI Trip Planner

Generate complete travel itineraries automatically.

### Example

```text
Input:

7 days
Budget: $800
Interests: Nature, Adventure

Output:

Day 1 - Kathmandu
Day 2 - Bhaktapur
Day 3 - Pokhara
Day 4 - Sarangkot
Day 5 - Ghandruk
Day 6 - Pokhara
Day 7 - Kathmandu
```

### Included Information

- Attractions
- Accommodation
- Food Recommendations
- Transportation
- Budget Breakdown
- Estimated Travel Time
- Weather Suggestions

---

# 🏔️ Trek Planning System

Specialized AI planning for Nepal's trekking routes.

### Supported Treks

- Everest Base Camp
- Annapurna Base Camp
- Annapurna Circuit
- Mardi Himal
- Langtang Valley
- Manaslu Circuit
- Upper Mustang
- Gokyo Lakes
- Poon Hill
- Kanchenjunga

### Trek Features

- Permit Information
- Route Planning
- Elevation Profile
- Accommodation Suggestions
- Packing Lists
- Difficulty Rating
- Cost Estimation
- Weather Guidance

---

# 🏨 Tourism Marketplace

A multi-vendor marketplace for tourism businesses.

---

## Business Categories

### Accommodation

- Hotels
- Resorts
- Homestays
- Guest Houses
- Hostels

### Food & Dining

- Restaurants
- Cafes
- Local Eateries

### Adventure

- Trekking Agencies
- Tour Operators
- Guides
- Adventure Sports

### Transportation

- Taxi Services
- Car Rentals
- Bus Operators
- Flight Operators

---

## Business Dashboard

Business owners can:

- Create listings
- Manage listings
- Upload photos
- Track leads
- Run advertisements
- View analytics
- Manage bookings
- Respond to reviews

---

# ⭐ Review & Reputation System

### Features

- Verified Reviews
- Photo Reviews
- AI Moderation
- Sentiment Analysis
- Rating Breakdown
- Business Reputation Score

### AI Moderation

Detects:

- Spam Reviews
- Fake Reviews
- Offensive Language
- Promotional Abuse

---

# 🎯 Personalized Recommendation Engine

Recommendations are generated using:

### User Signals

- Budget
- Travel Duration
- Location
- Search History
- Interests
- Season
- Weather

### Recommendation Categories

- Hotels
- Restaurants
- Treks
- Activities
- Attractions
- Tour Packages

---

# 📍 Interactive Maps

Interactive location-based discovery.

### Features

- Nearby Attractions
- Hotel Locations
- Trek Routes
- Tourist Destinations
- Restaurant Discovery

### Map Technology

```text
OpenStreetMap
+
Leaflet
```

---

# 🌍 Multi-Language Support

Supported Languages:

- English
- Nepali
- Hindi
- Chinese
- Japanese
- German
- French
- Spanish
- Russian
- Arabic

### AI Translation

The chatbot automatically responds in the user's preferred language.

---

# 📱 Progressive Web App (PWA)

Offline-first architecture.

### Features

- Offline Access
- Cached Itineraries
- Installable App
- Push Notifications
- Background Sync

---

# 💰 Monetization Strategy

---

## Sponsored Listings

Businesses can promote listings.

### Placement Types

- Search Results
- Homepage
- Category Pages
- Chatbot Recommendations

---

## Lead Marketplace

Travel agencies purchase qualified leads.

### Process

```text
Traveler Request
       │
       ▼
Lead Qualification
       │
       ▼
Agency Purchase
       │
       ▼
Lead Delivery
```

---

## Booking Commission

Revenue from:

- Hotel Bookings
- Tour Packages
- Trek Packages
- Guide Hiring
- Transportation

---

## Premium Business Plans

### Basic

- Business Listing
- Reviews

### Professional

- Featured Listings
- Analytics

### Enterprise

- Lead Management
- Advertisement Tools
- API Access

---

## White Label API

Travel agencies can integrate:

- Chatbot
- Search Engine
- Recommendation Engine
- Itinerary Generator

---

# 📊 Analytics & Reporting

### Business Analytics

- Listing Views
- Click Through Rate
- Lead Conversion
- Revenue Tracking

### Platform Analytics

- Active Users
- Search Volume
- Popular Destinations
- Booking Trends

---

# 🏗️ System Architecture

```text
┌─────────────────────────────┐
│          Next.js            │
│         Frontend            │
└──────────────┬──────────────┘
               │
               ▼
┌─────────────────────────────┐
│         NestJS API          │
│      Modular Monolith       │
└──────────────┬──────────────┘
               │
     ┌─────────┼──────────┐
     ▼         ▼          ▼
 PostgreSQL   Redis     MinIO
  + pgvector  Cache     Storage
     │
     ▼
┌─────────────────────────────┐
│      AI Microservices       │
│         FastAPI             │
└──────────────┬──────────────┘
               │
               ▼
      DeepSeek / Ollama
```

---

# 🛠️ Technology Stack

| Layer | Technology |
|---------|------------|
| Frontend | Next.js 15 |
| UI | Tailwind CSS |
| Components | ShadCN UI |
| State Management | Zustand |
| API Layer | NestJS |
| Database | PostgreSQL |
| Vector Search | pgvector |
| Cache | Redis |
| Storage | MinIO |
| AI Services | FastAPI |
| LLM | DeepSeek / Ollama |
| Maps | Leaflet |
| Search | Hybrid Search |
| Monitoring | Grafana |
| Metrics | Prometheus |
| Reverse Proxy | Nginx |
| Deployment | Docker |

---

# 📂 Project Structure

```text
nepal-tourism-ai/
│
├── apps/
│   ├── frontend/
│   ├── api/
│   └── ai-services/
│
├── packages/
│   ├── ui/
│   ├── shared/
│   └── config/
│
├── infrastructure/
│   ├── docker/
│   ├── nginx/
│   └── monitoring/
│
├── docs/
├── scripts/
├── .env.example
└── README.md
```

---

# 🚀 Local Development

## Requirements

- Node.js 22+
- PostgreSQL 16+
- Redis
- Docker
- Python 3.12+

---

## Installation

```bash
git clone https://github.com/yourusername/nepal-tourism-ai.git

cd nepal-tourism-ai

npm install
```

---

## Start Development

```bash
docker compose up -d

npm run dev
```

---

## Services

```text
Frontend      http://localhost:3000

API           http://localhost:4000

AI Service    http://localhost:8000

PostgreSQL    localhost:5432

Redis         localhost:6379
```

---

# 🔒 Security

### Features

- JWT Authentication
- OAuth Login
- RBAC Permissions
- Rate Limiting
- Audit Logs
- Encrypted Storage
- Secure File Uploads

---

# 📈 Future Roadmap

### Phase 1

- AI Chatbot
- Hotel Listings
- Trek Listings
- Business Dashboard

### Phase 2

- Booking Engine
- Payment Integration
- Lead Marketplace

### Phase 3

- Mobile App
- AI Voice Assistant
- Smart Trip Planner

### Phase 4

- International Expansion
- AI Travel Agent
- Dynamic Pricing Engine

---

# 🤝 Contributing

Contributions are welcome.

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to your branch
5. Create a Pull Request

---

# 📜 License

Licensed under the MIT License.

---

# ❤️ Built for Nepal

Nepal Tourism AI aims to digitally transform Nepal's tourism industry by connecting travelers with local businesses through artificial intelligence, smart recommendations, and modern technology.

**Explore Nepal Smarter. Travel Better. 🇳🇵🏔️**