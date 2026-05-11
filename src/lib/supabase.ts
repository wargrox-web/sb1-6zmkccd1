import { createClient } from '@supabase/supabase-js';

const supabaseUrl = import.meta.env.VITE_SUPABASE_URL as string;
const supabaseAnonKey = import.meta.env.VITE_SUPABASE_ANON_KEY as string;

export const supabase = createClient(supabaseUrl, supabaseAnonKey);

export interface Player {
  id: string;
  name: string;
  level: number;
  resets: number;
  master_resets: number;
  class: string;
  guild: string;
  points: number;
}

export interface Clan {
  id: string;
  name: string;
  master: string;
  members: number;
  score: number;
  wins: number;
  losses: number;
}

export interface Killer {
  id: string;
  name: string;
  class: string;
  kills: number;
  deaths: number;
  guild: string;
}
