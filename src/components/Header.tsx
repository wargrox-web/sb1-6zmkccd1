import { useState, useEffect } from 'react';
import { Sword, Menu, X, Zap } from 'lucide-react';

const navLinks = [
  { label: 'Inicio', href: '#home' },
  { label: 'Rankings', href: '#rankings' },
  { label: 'Clanes', href: '#clanes' },
  { label: 'Asesinos', href: '#asesinos' },
  { label: 'Pack Inicio', href: '#pack' },
  { label: 'Streams', href: '#streams' },
  { label: 'Chat IA', href: '#chat' },
];

export default function Header() {
  const [scrolled, setScrolled] = useState(false);
  const [menuOpen, setMenuOpen] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 40);
    window.addEventListener('scroll', onScroll);
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  return (
    <header
      className={`fixed top-0 left-0 right-0 z-50 transition-all duration-500 ${
        scrolled
          ? 'bg-[#060c1a]/95 backdrop-blur-md shadow-[0_0_30px_rgba(220,180,50,0.15)] border-b border-yellow-500/20'
          : 'bg-transparent'
      }`}
    >
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex items-center justify-between h-16 md:h-20">
          <a href="#home" className="flex items-center gap-2 group">
            <div className="relative">
              <Sword className="w-7 h-7 text-yellow-400 group-hover:text-yellow-300 transition-colors" />
              <Zap className="w-3 h-3 text-orange-400 absolute -top-1 -right-1 animate-pulse" />
            </div>
            <div className="flex flex-col leading-none">
              <span className="text-yellow-400 font-black text-lg tracking-widest uppercase">MU</span>
              <span className="text-white/80 text-[10px] tracking-[0.3em] uppercase">Season 6</span>
            </div>
          </a>

          <nav className="hidden md:flex items-center gap-1">
            {navLinks.map((link) => (
              <a
                key={link.href}
                href={link.href}
                className="px-3 py-2 text-sm text-gray-300 hover:text-yellow-400 transition-colors relative group"
              >
                {link.label}
                <span className="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-yellow-400 group-hover:w-3/4 transition-all duration-300" />
              </a>
            ))}
          </nav>

          <div className="flex items-center gap-3">
            <a
              href="#pack"
              className="hidden sm:flex items-center gap-1.5 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-400 hover:to-orange-400 text-black font-bold text-sm px-4 py-2 rounded-lg transition-all duration-300 shadow-[0_0_15px_rgba(234,179,8,0.4)] hover:shadow-[0_0_25px_rgba(234,179,8,0.6)]"
            >
              <Zap className="w-4 h-4" />
              Registrarse
            </a>
            <button
              className="md:hidden text-gray-300 hover:text-yellow-400 transition-colors"
              onClick={() => setMenuOpen(!menuOpen)}
            >
              {menuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
            </button>
          </div>
        </div>
      </div>

      <div
        className={`md:hidden transition-all duration-300 overflow-hidden ${
          menuOpen ? 'max-h-96 opacity-100' : 'max-h-0 opacity-0'
        } bg-[#060c1a]/98 border-t border-yellow-500/20`}
      >
        <nav className="flex flex-col px-4 py-3 gap-1">
          {navLinks.map((link) => (
            <a
              key={link.href}
              href={link.href}
              onClick={() => setMenuOpen(false)}
              className="px-3 py-2.5 text-sm text-gray-300 hover:text-yellow-400 hover:bg-yellow-500/10 rounded-lg transition-colors"
            >
              {link.label}
            </a>
          ))}
          <a
            href="#pack"
            onClick={() => setMenuOpen(false)}
            className="mt-2 flex items-center justify-center gap-1.5 bg-gradient-to-r from-yellow-500 to-orange-500 text-black font-bold text-sm px-4 py-2.5 rounded-lg"
          >
            <Zap className="w-4 h-4" />
            Registrarse
          </a>
        </nav>
      </div>
    </header>
  );
}
