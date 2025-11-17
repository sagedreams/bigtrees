import { promises as fs } from 'fs';
import path from 'path';
import type { Trail, InterpretiveStop } from '@/types';

let cachedMapData: { trail: Trail; stops: InterpretiveStop[] } | null = null;

/**
 * Load North Grove Trail map data
 */
export async function loadMapData(): Promise<{ trail: Trail; stops: InterpretiveStop[] }> {
  if (cachedMapData) {
    return cachedMapData;
  }

  const filePath = path.join(process.cwd(), 'data', 'north-grove-map.json');
  const fileContents = await fs.readFile(filePath, 'utf8');
  cachedMapData = JSON.parse(fileContents) as { trail: Trail; stops: InterpretiveStop[] };
  
  return cachedMapData;
}

/**
 * Get North Grove Trail
 */
export async function getNorthGroveTrail(): Promise<Trail> {
  const data = await loadMapData();
  return data.trail;
}

/**
 * Get all stops for North Grove Trail
 */
export async function getNorthGroveStops(): Promise<InterpretiveStop[]> {
  const data = await loadMapData();
  return data.stops;
}

/**
 * Get a specific stop by number
 */
export async function getNorthGroveStop(stopNumber: number): Promise<InterpretiveStop | undefined> {
  const stops = await getNorthGroveStops();
  return stops.find(s => s.stop_number === stopNumber);
}

