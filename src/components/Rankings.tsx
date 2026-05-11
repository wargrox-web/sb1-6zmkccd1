import { useState, useEffect } from 'react';
import { Trophy, RefreshCw, Crown, Skull, Users, Sword } from 'lucide-react';
import { supabase, type Player, type Clan, type Killer } from '../lib/supabase';

type Tab = 'resets' | 'master' | 'clanes' | 'asesinos';

const classColors: Record<string, string> = {
  'Dark Knight': 'text-red-400',
  'Blade Knight': 'text-red-400',
  'Dark Wizard': 'text-blue-400',
  'Soul Master': 'text-blue-400',
  'Elf': 'text-green-400',
  'High Elf': 'text-green-400',
  'Dark Lord': 'text-yellow-400',
  'Summoner': 'text-purple-400',
  'Rage Fighter': 'text-orange-400',
};

function getRankStyle(rank: number) {
  if (rank === 1) return 'text-yellow-400 drop-shadow-[0_0_8px_rgba(234,179,8,0.8)]';
  if (rank === 2) return 'text-gray-300';
  if (rank === 3) return 'text-amber-600';
  return 'text-gray-500';
}

function RankIcon({ rank }: { rank: number }) {
  if (rank === 1) return <Crown className="w-4 h-4 text-yellow-400" />;
  if (rank === 2) return <Crown className="w-4 h-4 text-gray-300" />;
  if (rank === 3) return <Crown className="w-4 h-4 text-amber-600" />;
  return <span className={`text-xs font-bold ${getRankStyle(rank)}`}>#{rank}</span>;
}

export default function Rankings() {
  const [tab, setTab] = useState<Tab>('resets');
  const [players, setPlayers] = useState<Player[]>([]);
  const [clans, setClans] = useState<Clan[]>([]);
  const [killers, setKillers] = useState<Killer[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchAll();
  }, []);

  async function fetchAll() {
    setLoading(true);
    const [pRes, cRes, kRes] = await Promise.all([
      supabase.from('players').select('*').order('resets', { ascending: false }).limit(10),
      supabase.from('clans').select('*').order('score', { ascending: false }).limit(10),
      supabase.from('killers').select('*').order('kills', { ascending: false }).limit(10),
    ]);
    if (pRes.data) setPlayers(pRes.data);
    if (cRes.data) setClans(cRes.data);
    if (kRes.data) setKillers(kRes.data);
    setLoading(false);
  }

  const tabs: { id: Tab; label: string; icon: typeof Trophy }[] = [
    { id: 'resets', label: 'Resets', icon: RefreshCw },
    { id: 'master', label: 'Master Reset', icon: Crown },
    { id: 'clanes', label: 'Clanes', icon: Users },
    { id: 'asesinos', label: 'Asesinos', icon: Skull },
  ];

  return (
    <section id="rankings" className="py-24 relative overflow-hidden">
      <div className="absolute inset-0 bg-[#020814]" />
      <div className="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom,rgba(234,179,8,0.04)_0%,transparent_70%)]" />

      <div className="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-12">
          <span className="inline-flex items-center gap-1.5 bg-yellow-500/15 border border-yellow-500/30 text-yellow-400 text-xs font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
            <Trophy className="w-3 h-3" />
            Hall of Fame
          </span>
          <h2 className="text-3xl md:text-5xl font-black text-white mb-3">
            Rankings <span className="text-yellow-400">del Servidor</span>
          </h2>
          <p className="text-gray-400">Los guerreros más poderosos de MU Season 6</p>
        </div>

        <div className="flex overflow-x-auto gap-2 mb-6 pb-1">
          {tabs.map((t) => {
            const Icon = t.icon;
            return (
              <button
                key={t.id}
                onClick={() => setTab(t.id)}
                className={`flex items-center gap-2 px-4 py-2.5 rounded-xl font-bold text-sm whitespace-nowrap transition-all duration-300 flex-shrink-0 ${
                  tab === t.id
                    ? 'bg-gradient-to-r from-yellow-500 to-orange-500 text-black shadow-[0_0_15px_rgba(234,179,8,0.4)]'
                    : 'bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white border border-white/10'
                }`}
              >
                <Icon className="w-4 h-4" />
                {t.label}
              </button>
            );
          })}
          <button
            onClick={fetchAll}
            className="flex items-center gap-1.5 px-3 py-2.5 rounded-xl text-gray-500 hover:text-yellow-400 bg-white/5 hover:bg-white/10 border border-white/10 transition-all duration-300 flex-shrink-0 ml-auto"
          >
            <RefreshCw className={`w-4 h-4 ${loading ? 'animate-spin' : ''}`} />
          </button>
        </div>

        <div className="rounded-2xl border border-white/10 overflow-hidden bg-[#060c1a]">
          {loading ? (
            <div className="flex items-center justify-center py-20">
              <div className="w-8 h-8 border-2 border-yellow-500/30 border-t-yellow-500 rounded-full animate-spin" />
            </div>
          ) : (
            <>
              {tab === 'resets' && (
                <table className="w-full">
                  <thead>
                    <tr className="border-b border-white/10 bg-white/5">
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider w-12">#</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Jugador</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider hidden sm:table-cell">Clase</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider hidden md:table-cell">Guild</th>
                      <th className="px-4 py-3 text-right text-xs text-gray-500 uppercase tracking-wider">Resets</th>
                    </tr>
                  </thead>
                  <tbody>
                    {players.map((p, i) => (
                      <tr key={p.id} className="border-b border-white/5 hover:bg-white/5 transition-colors group">
                        <td className="px-4 py-3.5">
                          <div className="flex items-center justify-center w-6">
                            <RankIcon rank={i + 1} />
                          </div>
                        </td>
                        <td className="px-4 py-3.5">
                          <span className={`font-bold text-sm ${i < 3 ? 'text-white' : 'text-gray-300'}`}>{p.name}</span>
                        </td>
                        <td className="px-4 py-3.5 hidden sm:table-cell">
                          <span className={`text-xs font-medium ${classColors[p.class] || 'text-gray-400'}`}>{p.class}</span>
                        </td>
                        <td className="px-4 py-3.5 hidden md:table-cell">
                          <span className="text-xs text-gray-500">{p.guild || '-'}</span>
                        </td>
                        <td className="px-4 py-3.5 text-right">
                          <span className={`font-black text-sm ${i === 0 ? 'text-yellow-400' : 'text-gray-300'}`}>{p.resets}</span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              )}

              {tab === 'master' && (
                <table className="w-full">
                  <thead>
                    <tr className="border-b border-white/10 bg-white/5">
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider w-12">#</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Jugador</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider hidden sm:table-cell">Clase</th>
                      <th className="px-4 py-3 text-right text-xs text-gray-500 uppercase tracking-wider">MR</th>
                      <th className="px-4 py-3 text-right text-xs text-gray-500 uppercase tracking-wider">Resets</th>
                    </tr>
                  </thead>
                  <tbody>
                    {[...players].sort((a, b) => b.master_resets - a.master_resets).map((p, i) => (
                      <tr key={p.id} className="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td className="px-4 py-3.5">
                          <div className="flex items-center justify-center w-6">
                            <RankIcon rank={i + 1} />
                          </div>
                        </td>
                        <td className="px-4 py-3.5">
                          <span className={`font-bold text-sm ${i < 3 ? 'text-white' : 'text-gray-300'}`}>{p.name}</span>
                        </td>
                        <td className="px-4 py-3.5 hidden sm:table-cell">
                          <span className={`text-xs font-medium ${classColors[p.class] || 'text-gray-400'}`}>{p.class}</span>
                        </td>
                        <td className="px-4 py-3.5 text-right">
                          <span className={`font-black text-sm ${i === 0 ? 'text-yellow-400' : 'text-gray-300'}`}>{p.master_resets}</span>
                        </td>
                        <td className="px-4 py-3.5 text-right">
                          <span className="text-gray-500 text-xs">{p.resets}</span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              )}

              {tab === 'clanes' && (
                <table className="w-full">
                  <thead>
                    <tr className="border-b border-white/10 bg-white/5">
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider w-12">#</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Clan</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider hidden sm:table-cell">Master</th>
                      <th className="px-4 py-3 text-right text-xs text-gray-500 uppercase tracking-wider hidden md:table-cell">Miembros</th>
                      <th className="px-4 py-3 text-right text-xs text-gray-500 uppercase tracking-wider">Puntaje</th>
                    </tr>
                  </thead>
                  <tbody>
                    {clans.map((c, i) => (
                      <tr key={c.id} className="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td className="px-4 py-3.5">
                          <div className="flex items-center justify-center w-6">
                            <RankIcon rank={i + 1} />
                          </div>
                        </td>
                        <td className="px-4 py-3.5">
                          <div className="flex items-center gap-2">
                            <div className="w-7 h-7 rounded-lg bg-gradient-to-br from-yellow-500/20 to-orange-500/20 border border-yellow-500/30 flex items-center justify-center">
                              <Sword className="w-3.5 h-3.5 text-yellow-400" />
                            </div>
                            <span className={`font-bold text-sm ${i < 3 ? 'text-white' : 'text-gray-300'}`}>{c.name}</span>
                          </div>
                        </td>
                        <td className="px-4 py-3.5 hidden sm:table-cell">
                          <span className="text-xs text-gray-400">{c.master}</span>
                        </td>
                        <td className="px-4 py-3.5 text-right hidden md:table-cell">
                          <span className="text-xs text-gray-500">{c.members}</span>
                        </td>
                        <td className="px-4 py-3.5 text-right">
                          <span className={`font-black text-sm ${i === 0 ? 'text-yellow-400' : 'text-gray-300'}`}>
                            {c.score.toLocaleString()}
                          </span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              )}

              {tab === 'asesinos' && (
                <table className="w-full">
                  <thead>
                    <tr className="border-b border-white/10 bg-white/5">
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider w-12">#</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider">Jugador</th>
                      <th className="px-4 py-3 text-left text-xs text-gray-500 uppercase tracking-wider hidden sm:table-cell">Clase</th>
                      <th className="px-4 py-3 text-right text-xs text-gray-500 uppercase tracking-wider">Kills</th>
                      <th className="px-4 py-3 text-right text-xs text-gray-500 uppercase tracking-wider hidden md:table-cell">Muertes</th>
                    </tr>
                  </thead>
                  <tbody>
                    {killers.map((k, i) => (
                      <tr key={k.id} className="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td className="px-4 py-3.5">
                          <div className="flex items-center justify-center w-6">
                            <RankIcon rank={i + 1} />
                          </div>
                        </td>
                        <td className="px-4 py-3.5">
                          <div className="flex items-center gap-2">
                            {i < 3 && <Skull className={`w-3.5 h-3.5 ${i === 0 ? 'text-red-400' : 'text-gray-500'}`} />}
                            <span className={`font-bold text-sm ${i < 3 ? 'text-white' : 'text-gray-300'}`}>{k.name}</span>
                          </div>
                        </td>
                        <td className="px-4 py-3.5 hidden sm:table-cell">
                          <span className={`text-xs font-medium ${classColors[k.class] || 'text-gray-400'}`}>{k.class}</span>
                        </td>
                        <td className="px-4 py-3.5 text-right">
                          <span className={`font-black text-sm ${i === 0 ? 'text-red-400' : 'text-gray-300'}`}>{k.kills.toLocaleString()}</span>
                        </td>
                        <td className="px-4 py-3.5 text-right hidden md:table-cell">
                          <span className="text-xs text-gray-500">{k.deaths.toLocaleString()}</span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              )}
            </>
          )}
        </div>
      </div>
    </section>
  );
}
