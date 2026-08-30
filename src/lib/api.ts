/**
 * Ohjay Media - API Client
 * Connects frontend to PHP backend endpoints with offline/fallback resilience.
 */

import { type VideoItem } from "@/components/site/VideoCard";

export const DEFAULT_REELS: VideoItem[] = [
  {
    title: "Neon Nights Campaign",
    category: "Brand Film",
    year: "2026",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4",
    poster: "https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=600&q=80",
  },
  {
    title: "Lagos Fashion Week",
    category: "Event Coverage",
    year: "2025",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4",
    poster: "https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?auto=format&fit=crop&w=600&q=80",
  },
  {
    title: "The Ohjay Show — Ep. 12",
    category: "TV/Radio Anchor",
    year: "2025",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4",
    poster: "https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=600&q=80",
  },
  {
    title: "Bloom Skincare",
    category: "Product Commercial",
    year: "2025",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4",
    poster: "https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=600&q=80",
  },
  {
    title: "Sound Sessions Live",
    category: "Music Video",
    year: "2024",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4",
    poster: "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=600&q=80",
  },
  {
    title: "Founders Series",
    category: "Documentary",
    year: "2024",
    src: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/SubaruOutbackOnStreetAndDirt.mp4",
    poster: "https://images.unsplash.com/photo-1498038432885-c6f3f1b912ee?auto=format&fit=crop&w=600&q=80",
  },
];

/**
 * Fetch reels from PHP Backend (/api/reels.php)
 */
export async function fetchReels(): Promise<VideoItem[]> {
  try {
    const res = await fetch("/api/reels.php", {
      headers: {
        Accept: "application/json",
      },
    });

    if (!res.ok) {
      console.warn("Failed to fetch reels from backend, using default portfolio list.");
      return DEFAULT_REELS;
    }

    const data = await res.json();
    if (Array.isArray(data) && data.length > 0) {
      return data.map((item: any) => ({
        title: item.title || "Untitled Reel",
        category: item.category || "Videography",
        year: String(item.year || new Date().getFullYear()),
        src: item.src || (item.videoFile ? `/api/stream.php?video=${encodeURIComponent(item.videoFile)}` : ""),
        poster: item.poster || (item.posterFile ? `/storage/posters/${encodeURIComponent(item.posterFile)}` : ""),
      }));
    }

    return DEFAULT_REELS;
  } catch (err) {
    console.warn("Backend API unavailable, using fallback reels data.", err);
    return DEFAULT_REELS;
  }
}

/**
 * Submit contact inquiry to PHP Backend (/api/contact.php)
 */
export async function submitContactInquiry(payload: {
  name: string;
  email: string;
  service?: string;
  message: string;
}): Promise<{ success: boolean; message: string }> {
  try {
    const res = await fetch("/api/contact.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify(payload),
    });

    const data = await res.json();
    if (res.ok && data.success) {
      return { success: true, message: data.message || "Thank you! Your message has been sent." };
    }
    return { success: false, message: data.error || "Failed to submit inquiry. Please try again." };
  } catch (err) {
    return { success: false, message: "Network error submitting inquiry." };
  }
}
