/**
 * Map coordinates for the 26 interpretive stops on the North Grove Trail map
 * Coordinates are in percentage (0-100) for responsive positioning
 * Based on the map image with stops numbered 1-26
 * 
 * Note: These are estimated positions. You may need to adjust based on the actual image.
 */

export interface StopCoordinate {
  stop_number: number;
  x: number; // percentage from left (0-100)
  y: number; // percentage from top (0-100)
}

export const stopCoordinates: StopCoordinate[] = [
  // Stop 1 - Big Stump & Sentinels (near center-left, Big Stump area)
  { stop_number: 1, x: 25, y: 45 },
  
  // Stop 2 - Giant Sequoias & Trail Junction (near stop 1, junction area)
  { stop_number: 2, x: 30, y: 50 },
  
  // Stop 3 - Fallen Sequoia Branch Section (continuing along trail)
  { stop_number: 3, x: 35, y: 52 },
  
  // Stop 4 - Wind-fallen Giant & Root System
  { stop_number: 4, x: 40, y: 55 },
  
  // Stop 5 - Empire State Tree
  { stop_number: 5, x: 45, y: 58 },
  
  // Stop 6 - Spiral Growth Tree
  { stop_number: 6, x: 50, y: 60 },
  
  // Stop 7 - Granite State Tree
  { stop_number: 7, x: 55, y: 62 },
  
  // Stop 8 - Siamese Twins
  { stop_number: 8, x: 60, y: 64 },
  
  // Stop 9 - Pacific Yew Zone
  { stop_number: 9, x: 65, y: 66 },
  
  // Stop 10 - Old Bachelor & Big Tree Creek (creek crossing area)
  { stop_number: 10, x: 70, y: 68 },
  
  // Stop 11 - Mother and Son Trees & Vertical Habitat
  { stop_number: 11, x: 72, y: 65 },
  
  // Stop 12 - Hercules Fallen Giant
  { stop_number: 12, x: 70, y: 60 },
  
  // Stop 13 - Father of the Forest & Snow Plant
  { stop_number: 13, x: 65, y: 55 },
  
  // Stop 14 - Burls, Fire Scars, and Food Plants
  { stop_number: 14, x: 60, y: 52 },
  
  // Stop 15 - Mother of the Forest (Bark-Stripped Snag)
  { stop_number: 15, x: 55, y: 50 },
  
  // Stop 16 - 1908 Burn Area & Young Sequoias
  { stop_number: 16, x: 50, y: 48 },
  
  // Stop 17 - Carson-Emigrant Trail, Snowshoe Thompson & Mother of the Forest Display
  { stop_number: 17, x: 45, y: 46 },
  
  // Stop 18 - Heart of the Grove & Old Crowns
  { stop_number: 18, x: 40, y: 44 },
  
  // Stop 19 - Lincoln Tree & Cones/Seeds
  { stop_number: 19, x: 35, y: 42 },
  
  // Stop 20 - Sierra Mixed-Conifer Community
  { stop_number: 20, x: 30, y: 40 },
  
  // Stop 21 - Pioneer Cabin Tree (Fallen Tunnel Tree)
  { stop_number: 21, x: 25, y: 38 },
  
  // Stop 22 - Fire Scar & Prescribed Fire
  { stop_number: 22, x: 30, y: 36 },
  
  // Stop 23 - Three Graces & Redwood Comparison
  { stop_number: 23, x: 35, y: 34 },
  
  // Stop 24 - Large Twin Giants
  { stop_number: 24, x: 40, y: 32 },
  
  // Stop 25 - Fricot Group & Preservation History
  { stop_number: 25, x: 45, y: 30 },
  
  // Stop 26 - Bark Platform & Bark Ecology (near end of loop)
  { stop_number: 26, x: 50, y: 28 },
];

/**
 * Get coordinates for a specific stop
 */
export function getStopCoordinates(stopNumber: number): StopCoordinate | undefined {
  return stopCoordinates.find(coord => coord.stop_number === stopNumber);
}

/**
 * Get all coordinates
 */
export function getAllStopCoordinates(): StopCoordinate[] {
  return stopCoordinates;
}

