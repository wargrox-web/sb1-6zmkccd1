import { Tv, Radio, ExternalLink, Users } from 'lucide-react';

const streamers = [
  {
    name: 'MuKingLatam',
    platform: 'TikTok',
    handle: '@mukinglatam',
    description: 'Gameplay diario, eventos y guías para nuevos jugadores.',
    viewers: '12.4K',
    isLive: true,
    avatar: 'https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face',
    url: '#',
  },
  {
    name: 'DarkWarriorMU',
    platform: 'TikTok',
    handle: '@darkwarriormu',
    description: 'PvP avanzado, tips y estrategias para dominar el servidor.',
    viewers: '8.7K',
    isLive: true,
    avatar: 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face',
    url: '#',
  },
  {
    name: 'ElMaestroMU',
    platform: 'TikTok',
    handle: '@elmaestromu',
    description: 'Guías de crafting, mejoras y reset ultra rápido.',
    viewers: '5.2K',
    isLive: false,
    avatar: 'https://images.pexels.com/photos/1681010/pexels-photo-1681010.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face',
    url: '#',
  },
  {
    name: 'ProHunterMU',
    platform: 'TikTok',
    handle: '@prohuntermu',
    description: 'Ranking de asesinos, duelos y Chaos Castle en vivo.',
    viewers: '3.8K',
    isLive: false,
    avatar: 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=150&h=150&fit=crop&crop=face',
    url: '#',
  },
];

export default function LiveStream() {
  return (
    <section id="streams" className="py-24 relative overflow-hidden">
      <div className="absolute inset-0 bg-[#060c1a]" />
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(234,179,8,0.05)_0%,transparent_60%)]" />
      <div className="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-yellow-500/30 to-transparent" />

      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-12">
          <span className="inline-flex items-center gap-1.5 bg-red-500/15 border border-red-500/30 text-red-400 text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
            <Radio className="w-3 h-3 animate-pulse" />
            Streamers en Vivo
          </span>
          <h2 className="text-3xl md:text-5xl font-black text-white mb-3">
            Live <span className="text-yellow-400">TikTok</span> Streams
          </h2>
          <p className="text-gray-400">Sigue a los TikTokers oficiales del servidor y aprende de los mejores</p>
        </div>

        <div className="relative rounded-2xl overflow-hidden border border-white/10 mb-8 group cursor-pointer">
          <img
            src="https://images.pexels.com/photos/3165335/pexels-photo-3165335.jpeg?auto=compress&cs=tinysrgb&w=1600&h=600&fit=crop"
            alt="Stream featured"
            className="w-full h-64 md:h-80 object-cover group-hover:scale-105 transition-transform duration-700"
          />
          <div className="absolute inset-0 bg-gradient-to-t from-[#020814]/90 via-[#020814]/50 to-transparent" />
          <div className="absolute inset-0 flex flex-col justify-end p-6 md:p-10">
            <div className="flex items-center gap-3 mb-3">
              <span className="flex items-center gap-1.5 bg-red-500 text-white text-xs font-black px-2.5 py-1 rounded-lg animate-pulse">
                <Radio className="w-3 h-3" /> EN VIVO
              </span>
              <span className="flex items-center gap-1 text-white/70 text-sm">
                <Users className="w-4 h-4" /> 12,400 espectadores
              </span>
            </div>
            <h3 className="text-2xl md:text-3xl font-black text-white mb-1">@mukinglatam</h3>
            <p className="text-gray-300 text-sm">Evento Blood Castle Season 6 — ¡Mirá en vivo y ganá premios!</p>
          </div>
          <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-16 h-16 rounded-full bg-white/10 backdrop-blur-md border border-white/30 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <Tv className="w-7 h-7 text-white" />
          </div>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          {streamers.map((s) => (
            <a
              key={s.name}
              href={s.url}
              className="block bg-[#0a1628] hover:bg-[#0d1c36] border border-white/10 hover:border-yellow-500/30 rounded-2xl p-5 transition-all duration-300 group"
            >
              <div className="flex items-center gap-3 mb-3">
                <div className="relative flex-shrink-0">
                  <img
                    src={s.avatar}
                    alt={s.name}
                    className="w-12 h-12 rounded-full object-cover border-2 border-white/20 group-hover:border-yellow-500/50 transition-colors"
                  />
                  {s.isLive && (
                    <span className="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-red-500 rounded-full border-2 border-[#0a1628] animate-pulse" />
                  )}
                </div>
                <div className="min-w-0">
                  <p className="font-bold text-white text-sm truncate">{s.name}</p>
                  <p className="text-gray-500 text-xs truncate">{s.handle}</p>
                </div>
              </div>

              <p className="text-gray-400 text-xs leading-relaxed mb-3">{s.description}</p>

              <div className="flex items-center justify-between">
                <div className="flex items-center gap-1 text-xs">
                  {s.isLive ? (
                    <span className="flex items-center gap-1 text-red-400 font-bold">
                      <Radio className="w-3 h-3 animate-pulse" /> EN VIVO
                    </span>
                  ) : (
                    <span className="text-gray-600">Offline</span>
                  )}
                </div>
                <div className="flex items-center gap-1 text-gray-500 text-xs">
                  <Users className="w-3 h-3" />
                  {s.viewers}
                </div>
              </div>

              <div className="mt-3 pt-3 border-t border-white/5 flex items-center gap-1 text-yellow-400 text-xs font-semibold group-hover:gap-2 transition-all duration-300">
                <ExternalLink className="w-3 h-3" />
                Ver en TikTok
              </div>
            </a>
          ))}
        </div>
      </div>
    </section>
  );
}
