import { useState, useEffect } from 'react';
import { ChevronLeft, ChevronRight, Zap, Sword } from 'lucide-react';

const slides = [
  {
    title: 'Bienvenido a MU Season 6',
    subtitle: 'El servidor más épico de Latinoamérica',
    description: 'Experiencia máxima de juego con balanceo profesional, eventos diarios y comunidad activa.',
    cta: 'Comenzar Ahora',
    image: 'https://images.pexels.com/photos/3165335/pexels-photo-3165335.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
    badge: 'NUEVO SERVIDOR',
  },
  {
    title: 'Pack de Inicio +11 / +16',
    subtitle: 'Set y Arma Full por 7 días',
    description: '5 resets de regalo + Buff inicial 250% EXP. Reclama tu pack en el Flag System.',
    cta: 'Ver Pack',
    image: 'https://images.pexels.com/photos/1552617/pexels-photo-1552617.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
    badge: 'PACK GRATIS',
  },
  {
    title: 'Eventos PvP Diarios',
    subtitle: 'Blood Castle · Devil Square · Chaos Castle',
    description: 'Compite con los mejores jugadores, sube en el ranking y gana recompensas exclusivas.',
    cta: 'Ver Rankings',
    image: 'https://images.pexels.com/photos/2007647/pexels-photo-2007647.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
    badge: 'EVENTOS 24/7',
  },
  {
    title: 'Sistema de Clanes',
    subtitle: 'Crea o únete a un clan poderoso',
    description: 'Guerra de clanes, castillo de caos y dominio de territorio. La batalla nunca termina.',
    cta: 'Ver Clanes',
    image: 'https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg?auto=compress&cs=tinysrgb&w=1920&h=1080&fit=crop',
    badge: 'CLAN WARS',
  },
];

export default function HeroSlider() {
  const [current, setCurrent] = useState(0);
  const [animating, setAnimating] = useState(false);

  useEffect(() => {
    const timer = setInterval(() => goTo((current + 1) % slides.length), 6000);
    return () => clearInterval(timer);
  }, [current]);

  const goTo = (index: number) => {
    if (animating) return;
    setAnimating(true);
    setTimeout(() => {
      setCurrent(index);
      setAnimating(false);
    }, 300);
  };

  const slide = slides[current];

  return (
    <section id="home" className="relative min-h-screen flex items-center overflow-hidden">
      <div
        className={`absolute inset-0 transition-opacity duration-700 ${animating ? 'opacity-0' : 'opacity-100'}`}
      >
        <img
          src={slide.image}
          alt={slide.title}
          className="w-full h-full object-cover"
        />
        <div className="absolute inset-0 bg-gradient-to-r from-[#020814]/95 via-[#020814]/70 to-[#020814]/30" />
        <div className="absolute inset-0 bg-gradient-to-t from-[#020814] via-transparent to-transparent" />
      </div>

      <div className="absolute inset-0 overflow-hidden pointer-events-none">
        {[...Array(12)].map((_, i) => (
          <div
            key={i}
            className="absolute w-1 h-1 bg-yellow-400 rounded-full animate-pulse opacity-40"
            style={{
              left: `${(i * 8 + 5) % 100}%`,
              top: `${(i * 13 + 10) % 80}%`,
              animationDelay: `${i * 0.3}s`,
              animationDuration: `${2 + (i % 3)}s`,
            }}
          />
        ))}
      </div>

      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24">
        <div
          className={`max-w-2xl transition-all duration-500 ${
            animating ? 'opacity-0 translate-y-4' : 'opacity-100 translate-y-0'
          }`}
        >
          <span className="inline-flex items-center gap-1.5 bg-yellow-500/20 border border-yellow-500/40 text-yellow-400 text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
            <Zap className="w-3 h-3" />
            {slide.badge}
          </span>

          <h1 className="text-4xl sm:text-5xl md:text-6xl font-black text-white leading-tight mb-3">
            {slide.title}
          </h1>

          <p className="text-xl text-yellow-300/90 font-semibold mb-3 tracking-wide">{slide.subtitle}</p>
          <p className="text-gray-300 text-base mb-8 leading-relaxed max-w-xl">{slide.description}</p>

          <div className="flex flex-wrap gap-3">
            <a
              href="#pack"
              className="flex items-center gap-2 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-400 hover:to-orange-400 text-black font-black text-sm px-6 py-3 rounded-xl transition-all duration-300 shadow-[0_0_25px_rgba(234,179,8,0.5)] hover:shadow-[0_0_40px_rgba(234,179,8,0.7)] hover:-translate-y-0.5"
            >
              <Sword className="w-4 h-4" />
              {slide.cta}
            </a>
            <a
              href="#rankings"
              className="flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 hover:border-yellow-500/50 text-white font-bold text-sm px-6 py-3 rounded-xl transition-all duration-300 backdrop-blur-sm"
            >
              Ver Rankings
            </a>
          </div>
        </div>

        <div className="flex items-center gap-2 mt-12">
          {slides.map((_, i) => (
            <button
              key={i}
              onClick={() => goTo(i)}
              className={`transition-all duration-300 rounded-full ${
                i === current
                  ? 'w-8 h-2 bg-yellow-400'
                  : 'w-2 h-2 bg-white/30 hover:bg-white/60'
              }`}
            />
          ))}
        </div>
      </div>

      <button
        onClick={() => goTo((current - 1 + slides.length) % slides.length)}
        className="absolute left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 flex items-center justify-center bg-black/40 hover:bg-yellow-500/30 border border-white/20 hover:border-yellow-500/60 text-white rounded-full transition-all duration-300 backdrop-blur-sm"
      >
        <ChevronLeft className="w-5 h-5" />
      </button>
      <button
        onClick={() => goTo((current + 1) % slides.length)}
        className="absolute right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 flex items-center justify-center bg-black/40 hover:bg-yellow-500/30 border border-white/20 hover:border-yellow-500/60 text-white rounded-full transition-all duration-300 backdrop-blur-sm"
      >
        <ChevronRight className="w-5 h-5" />
      </button>

      <div className="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-[#020814] to-transparent pointer-events-none" />
    </section>
  );
}
