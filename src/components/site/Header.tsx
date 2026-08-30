import { useState, useEffect } from "react";
import { Link, useLocation } from "@tanstack/react-router";
import { Menu, X } from "lucide-react";

interface HeaderProps {
  currentPath?: string;
}

export function Header({ currentPath }: HeaderProps) {
  const [isScrolled, setIsScrolled] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [isAdminLoggedIn, setIsAdminLoggedIn] = useState(false);
  const location = useLocation();

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 20);
    };
    window.addEventListener("scroll", handleScroll);
    return () => window.removeEventListener("scroll", handleScroll);
  }, []);

  // Check if admin is currently authenticated
  useEffect(() => {
    fetch("/api/auth.php?action=check")
      .then((res) => res.json())
      .then((data) => {
        if (data && data.authenticated) {
          setIsAdminLoggedIn(true);
        }
      })
      .catch(() => {
        // Not logged in or offline
      });
  }, []);

  // Close mobile menu on route or hash change
  useEffect(() => {
    setMobileMenuOpen(false);
  }, [location.pathname, location.hash]);

  const isAboutPage = location.pathname === "/about";

  return (
    <header
      className={`fixed inset-x-0 top-0 z-50 transition-all duration-300 ${
        isScrolled || mobileMenuOpen
          ? "border-b border-border/40 bg-background/90 backdrop-blur-xl py-3"
          : "bg-transparent border-b border-transparent py-5"
      }`}
    >
      <nav className="mx-auto flex max-w-6xl items-center justify-between px-6">
        <Link to="/" className="flex items-center gap-2">
          <img src="/logo.png" alt="Ohjay Media" className="h-8 md:h-10 w-auto object-contain" />
        </Link>

        {/* Desktop Navigation Links */}
        <div className="hidden gap-8 text-sm text-muted-foreground md:flex items-center">
          <Link
            to="/"
            hash="work"
            className={`transition-colors hover:text-primary ${!isAboutPage ? "text-foreground font-medium" : ""}`}
          >
            Work
          </Link>
          <Link
            to="/"
            hash="services"
            className="transition-colors hover:text-primary"
          >
            Services
          </Link>
          <Link
            to="/about"
            className={`transition-colors hover:text-primary ${isAboutPage ? "text-primary font-medium" : ""}`}
          >
            About
          </Link>
        </div>

        {/* Right CTA & Mobile Toggle */}
        <div className="flex items-center gap-3">
          {/* Admin Dashboard shortcut when logged in */}
          {isAdminLoggedIn && (
            <a
              href="/admin"
              className="inline-flex items-center gap-1.5 rounded-full border border-primary/40 bg-primary/15 px-3.5 py-1.5 text-xs font-bold text-primary hover:bg-primary hover:text-white transition-all shadow-xs"
              title="Return to Studio CMS Dashboard"
            >
              <span className="size-1.5 rounded-full bg-primary animate-pulse" />
              Studio CMS
            </a>
          )}

          <a
            href={isAboutPage ? "mailto:ohjaymedia@gmail.com" : "#contact"}
            className="rounded-full bg-primary px-4 py-2 text-xs md:text-sm font-semibold text-primary-foreground transition-transform hover:scale-105 hover:bg-primary/90"
          >
            {isAboutPage ? "Get in touch" : "Book a shoot"}
          </a>

          {/* Mobile Hamburger Toggle Button */}
          <button
            type="button"
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
            className="flex size-9 md:size-10 items-center justify-center rounded-full border border-border bg-card text-foreground md:hidden hover:border-primary transition-colors focus:outline-none cursor-pointer"
            aria-label="Toggle navigation menu"
          >
            {mobileMenuOpen ? <X className="size-4" /> : <Menu className="size-4" />}
          </button>
        </div>
      </nav>

      {/* Mobile Slide-down Overlay Menu */}
      {mobileMenuOpen && (
        <div className="md:hidden border-b border-border bg-background/95 backdrop-blur-2xl px-6 py-6 transition-all animate-in fade-in slide-in-from-top-4">
          <div className="flex flex-col gap-4 text-base font-medium">
            <Link
              to="/"
              hash="work"
              onClick={() => setMobileMenuOpen(false)}
              className="py-2 text-foreground/90 hover:text-primary transition-colors border-b border-border/30"
            >
              Work
            </Link>
            <Link
              to="/"
              hash="services"
              onClick={() => setMobileMenuOpen(false)}
              className="py-2 text-foreground/90 hover:text-primary transition-colors border-b border-border/30"
            >
              Services
            </Link>
            <Link
              to="/about"
              onClick={() => setMobileMenuOpen(false)}
              className={`py-2 transition-colors border-b border-border/30 ${
                isAboutPage ? "text-primary font-semibold" : "text-foreground/90 hover:text-primary"
              }`}
            >
              About
            </Link>

            {isAdminLoggedIn && (
              <a
                href="/admin"
                className="py-2 text-primary font-bold inline-flex items-center gap-2"
              >
                <span className="size-2 rounded-full bg-primary" />
                Studio CMS Dashboard
              </a>
            )}
          </div>
        </div>
      )}
    </header>
  );
}
