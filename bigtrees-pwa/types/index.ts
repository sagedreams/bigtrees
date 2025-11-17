/**
 * TypeScript types for Big Trees Trail Guide data
 */

export interface Park {
  name: string;
  grove: string;
  welcome_note: string;
  contact: {
    ranger_station_phone: string;
    tty_relay: string;
  };
  accessibility_notes: string[];
}

export interface Trail {
  name: string;
  type: string;
  distance_miles: number | null;
  estimated_time_hours: number[] | null;
  difficulty: "easy" | "moderate" | "strenuous" | null;
  description: string;
  notable_features: string[];
  wayfinding: {
    trail_markers?: string;
    start_area?: string;
    connections?: string[];
    junctions?: string[];
    rejoins?: string;
    notes?: string[];
  };
  visitor_guidelines?: string[];
  elevation_change_feet?: number;
  safety_notes?: string[];
}

export interface InterpretiveStop {
  stop_number: number;
  title: string;
  primary_trail: string;
  key_features: string[];
  historical_notes?: {
    discovery?: string;
    felling_year?: number;
    dimensions?: {
      diameter_ft_at_base?: number;
      height_ft?: number;
      age_years_at_felling?: number;
    };
    use?: string[];
    commentary?: string[];
    [key: string]: any;
  };
  ecology_notes?: {
    [key: string]: any;
  };
  measurements?: {
    [key: string]: any;
  };
  management_notes?: {
    [key: string]: any;
  };
  visitor_guidelines?: string[];
  wayfinding?: {
    [key: string]: any;
  };
}

export interface Facility {
  name: string;
  type: string;
  area: string;
  services?: string[];
  contact?: {
    phone?: string;
    tty_relay?: string;
  };
  description?: string;
  notes?: string[];
  accessibility_notes?: string[];
  campsite_numbering?: {
    example_numbers_on_map?: number[];
    note?: string;
  };
}

export interface MapLegend {
  trails: Array<{
    name: string;
    symbol_type: string;
    description: string;
    notes?: string[];
  }>;
  facilities_symbols: Array<{
    name: string;
    symbol_type: string;
    description: string;
    map_label_text?: string;
  }>;
  amenity_symbols: Array<{
    name: string;
    symbol_type: string;
    description: string;
    map_label_text?: string;
  }>;
  accessibility_symbols: Array<{
    name: string;
    symbol_type: string;
    description: string;
    map_label_text?: string;
  }>;
  natural_features_symbols: Array<{
    name: string;
    symbol_type: string;
    description: string;
    map_label_text?: string;
  }>;
}

export interface GuideMetadata {
  title: string;
  park: string;
  grove: string;
  publisher: string;
  publication_date: string;
  revision_date: string;
  authors: Array<{
    role: string;
    name: string;
  }>;
  association: {
    name: string;
    type: string;
    mission_summary: string;
    notes: string[];
  };
  accessibility: {
    alternate_formats_available: boolean;
    contact_for_alternate_formats: {
      ranger_station_phone: string;
      tty_relay: string;
    };
    general_statement: string;
  };
  source_note: string;
}

export interface BigTreesData {
  park: Park;
  trails: Trail[];
  interpretive_stops: InterpretiveStop[];
  map_legend: MapLegend;
  facilities: Facility[];
  guide_metadata: GuideMetadata;
}

export interface TrailWithStops extends Trail {
  stops: InterpretiveStop[];
}

