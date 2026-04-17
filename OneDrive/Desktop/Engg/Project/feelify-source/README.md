# Feelify 🚀

Emotion-aware talking avatar & chat analyzer. Analyzes text for emotions (happy/sad/angry/stressed), generates empathetic replies + humor, dynamic mood UI.

## ✨ Features
- **Real-time Emotion Analysis** (AI-powered via Supabase + Gemini)
- **Talking Avatar** (TTS + mood-reactive)
- **Tabs**: Chat, AvatarVoice, HumorMode, Analytics (charts), Profile
- **Personalities**: friendly, sarcastic, motivational
- **Mood Backgrounds** & gradients
- Responsive shadcn/ui + Tailwind

## 🛠 Tech Stack
- Frontend: React + TS + Vite + Tailwind + shadcn/ui + Tanstack Query + Zustand
- Backend: Supabase Edge Functions (analyze-emotion)
- AI: Gemini Flash (tool-calling for structured emotion/reply/joke)
- Other: Firebase, face-api.js, Recharts, lucide-react

## 🚀 Quick Start (Windows)
1. `npm install`
2. `npm run dev` (runs on http://localhost:8080)

**Scripts:**
- `npm run dev` - Development server
- `npm run build` - Production build
- `npm run lint` - ESLint
- `npm run test` - Vitest

## Structure
```
src/
├── App.tsx (Router + Providers)
├── pages/Index.tsx (Tabs: ChatAnalyzer, AvatarVoice, HumorMode, Analytics, Profile)
├── lib/ai.ts (Supabase AI call)
├── lib/emotions.ts (Lexicon + types)
└── store/messages.ts (Zustand)
```

## Supabase Setup
1. `supabase start` (local)
2. Deploy Edge Function: `supabase functions deploy analyze-emotion`
3. Set `LOVABLE_API_KEY` env var.

## API Response Example
```json
{
  "emotion": "happy",
  "sentiment": "positive",
  "intensity": 0.75,
  "keywords": ["great", "excited"],
  "reply": "That's awesome! Love your energy 😄",
  "joke": "Why did the happy programmer go broke? No cents in his code! 😉"
}
```

See `src/lib/emotions.ts` for emotion lexicon.
