import { promises as fs } from 'fs';
import path from 'path';
import type { BigTreesData, Trail, InterpretiveStop, TrailWithStops } from '@/types';

let cachedData: BigTreesData | null = null;

/**
 * Load and cache the JSON data
 */
export async function loadData(): Promise<BigTreesData> {
  if (cachedData) {
    return cachedData;
  }

  const filePath = path.join(process.cwd(), 'data', 'bigtrees_data.json');
  const fileContents = await fs.readFile(filePath, 'utf8');
  cachedData = JSON.parse(fileContents) as BigTreesData;
  
  return cachedData;
}

/**
 * Get park information
 */
export async function getPark() {
  const data = await loadData();
  return data.park;
}

/**
 * Get all trails
 */
export async function getTrails(): Promise<Trail[]> {
  const data = await loadData();
  return data.trails;
}

/**
 * Get a single trail by name
 */
export async function getTrailByName(name: string): Promise<Trail | undefined> {
  const trails = await getTrails();
  return trails.find(t => t.name === name);
}

/**
 * Get all interpretive stops
 */
export async function getStops(): Promise<InterpretiveStop[]> {
  const data = await loadData();
  return data.interpretive_stops;
}

/**
 * Get stops for a specific trail
 */
export async function getStopsByTrail(trailName: string): Promise<InterpretiveStop[]> {
  const stops = await getStops();
  return stops.filter(s => s.primary_trail === trailName);
}

/**
 * Get a single stop by stop number
 */
export async function getStopByNumber(stopNumber: number): Promise<InterpretiveStop | undefined> {
  const stops = await getStops();
  return stops.find(s => s.stop_number === stopNumber);
}

/**
 * Get trail with its associated stops
 */
export async function getTrailWithStops(trailName: string): Promise<TrailWithStops | undefined> {
  const trail = await getTrailByName(trailName);
  if (!trail) return undefined;

  const stops = await getStopsByTrail(trailName);
  return {
    ...trail,
    stops,
  };
}

/**
 * Get all trails with their stops
 */
export async function getAllTrailsWithStops(): Promise<TrailWithStops[]> {
  const trails = await getTrails();
  return Promise.all(
    trails.map(async (trail) => {
      const stops = await getStopsByTrail(trail.name);
      return {
        ...trail,
        stops,
      };
    })
  );
}

/**
 * Get all facilities
 */
export async function getFacilities() {
  const data = await loadData();
  return data.facilities;
}

/**
 * Get guide metadata
 */
export async function getGuideMetadata() {
  const data = await loadData();
  return data.guide_metadata;
}

