import { Shield, Sword, Zap, Gift, Star, Flag, Clock, ChevronRight } from 'lucide-react';

const perks = [
  {
    icon: Shield,
    title: 'Set Completo +11',
    description: 'Armadura completa de tu clase con opciones +11 para los primeros 7 días.',
    color: 'from-blue-500 to-cyan-500',
    glow: 'shadow-blue-500/30',
  },
  {
    icon: Sword,
    title: 'Arma +16 Full',
    description: 'Arma principal de tu clase con excellent opciones +16. Domina el servidor.',
    color: 'from-orange-500 to-red-500',
    glow: 'shadow-orange-500/30',
  },
  {
    icon: Zap,
    title: '5 Resets de Regalo',
    description: 'Comienza con 5 resets instantáneos para ponerte al nivel de los mejores.',
    color: 'from-yellow-500 to-amber-500',
    glow: 'shadow-yellow-500/30',
  },
  {
    icon: Star,
    title: 'Buff Inicial 250% EXP',
    description: 'Buff de experiencia aumentado al 250% para subir de nivel ultra rápido.',
    color: 'from-green-500 to-emerald-500',
    glow: 'shadow-green-500/30',
  },
];

export default function StarterPack() {
  return (
    <section id="pack" className="py-24 relative overflow-hidden">
      <div className="absolute inset-0 bg-[#060c1a]" />
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(234,179,8,0.06)_0%,transparent_70%)]" />
      <div className="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-yellow-500/50 to-transparent" />

      <div className="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-16">
          <span className="inline-flex items-center gap-1.5 bg-yellow-500/15 border border-yellow-500/30 text-yellow-400 text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
            <Gift className="w-3 h-3" />
            Exclusivo para Nuevos Jugadores
          </span>
          <h2 className="text-3xl md:text-5xl font-black text-white mb-4">
            Pack de Inicio <span className="text-yellow-400">Gratuito</span>
          </h2>
          <p className="text-gray-400 text-lg max-w-2xl mx-auto">
            Empieza con ventaja. Todo lo que necesitas para dominar desde el primer día en nuestro servidor Season 6.
          </p>
        </div>

        <div className="relative rounded-2xl overflow-hidden mb-12 border border-yellow-500/20">
          <div className="absolute inset-0 bg-gradient-to-br from-[#0a1628] to-[#070e1f]" />
          <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(234,179,8,0.1)_0%,transparent_60%)]" />

          <div className="absolute -top-10 -left-10 w-40 h-40 bg-yellow-500/10 rounded-full blur-2xl" />
          <div className="absolute -bottom-10 -right-10 w-40 h-40 bg-orange-500/10 rounded-full blur-2xl" />

          <div className="relative z-10 p-6 md:p-10">
            <div className="flex flex-col lg:flex-row gap-8 items-start">
              <div className="flex-shrink-0 w-full lg:w-64">
                <div className="relative rounded-xl overflow-hidden aspect-square lg:aspect-auto lg:h-64 border border-yellow-500/30">
                  <img
                    src="https://images.pexels.com/photos/1714208/pexels-photo-1714208.jpeg?auto=compress&cs=tinysrgb&w=600&h=600&fit=crop"
                    alt="Pack de inicio"
                    className="w-full h-full object-cover"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-[#020814]/80 via-transparent to-transparent" />
                  <div className="absolute top-3 left-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-black text-xs font-black px-2 py-1 rounded-lg tracking-wider">
                    GRATIS
                  </div>
                  <div className="absolute bottom-3 left-3 flex items-center gap-1 text-white/80 text-xs">
                    <Clock className="w-3 h-3 text-yellow-400" />
                    Válido 7 días
                  </div>
                </div>
              </div>

              <div className="flex-1">
                <div className="flex items-center gap-3 mb-6">
                  <div className="w-12 h-12 rounded-xl bg-gradient-to-br from-yellow-500 to-orange-500 flex items-center justify-center shadow-[0_0_20px_rgba(234,179,8,0.4)]">
                    <Gift className="w-6 h-6 text-black" />
                  </div>
                  <div>
                    <h3 className="text-xl font-black text-white">Pack Starter Season 6</h3>
                    <p className="text-yellow-400 text-sm font-semibold">Set +11 · Arma +16 Full · 5 Resets · 250% EXP</p>
                  </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                  {perks.map((perk) => {
                    const Icon = perk.icon;
                    return (
                      <div
                        key={perk.title}
                        className="flex items-start gap-3 bg-white/5 hover:bg-white/8 border border-white/10 hover:border-yellow-500/30 rounded-xl p-4 transition-all duration-300 group"
                      >
                        <div className={`w-9 h-9 rounded-lg bg-gradient-to-br ${perk.color} flex items-center justify-center flex-shrink-0 shadow-lg ${perk.glow} group-hover:scale-110 transition-transform duration-300`}>
                          <Icon className="w-4 h-4 text-white" />
                        </div>
                        <div>
                          <p className="text-white font-bold text-sm">{perk.title}</p>
                          <p className="text-gray-400 text-xs mt-0.5 leading-relaxed">{perk.description}</p>
                        </div>
                      </div>
                    );
                  })}
                </div>

                <div className="flex items-center gap-3 bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-4 mb-6">
                  <Flag className="w-5 h-5 text-yellow-400 flex-shrink-0" />
                  <div>
                    <p className="text-yellow-300 font-bold text-sm">Reclama en el Flag System</p>
                    <p className="text-gray-400 text-xs mt-0.5">
                      El pack + EXP 250% se activa automáticamente desde el Flag System al crear tu personaje.
                    </p>
                  </div>
                </div>

                <a
                  href="#"
                  className="inline-flex items-center gap-2 bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-400 hover:to-orange-400 text-black font-black px-6 py-3 rounded-xl transition-all duration-300 shadow-[0_0_20px_rgba(234,179,8,0.4)] hover:shadow-[0_0_35px_rgba(234,179,8,0.6)] hover:-translate-y-0.5 text-sm"
                >
                  Crear Cuenta y Reclamar Pack
                  <ChevronRight className="w-4 h-4" />
                </a>
              </div>
            </div>
          </div>
        </div>

        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
          {[
            { value: '24/7', label: 'Servidor Online' },
            { value: '5x', label: 'Resets de Regalo' },
            { value: '+16', label: 'Arma Full' },
            { value: '250%', label: 'EXP Inicial' },
          ].map((stat) => (
            <div
              key={stat.label}
              className="text-center bg-white/5 border border-white/10 rounded-xl p-4 hover:border-yellow-500/30 hover:bg-yellow-500/5 transition-all duration-300"
            >
              <p className="text-3xl font-black text-yellow-400 mb-1">{stat.value}</p>
              <p className="text-gray-400 text-sm">{stat.label}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
