export interface SpotlightCommandPayload {
  id: string;
  title: string;
  description?: string | null;
  icon?: string | null;
  group: string;
  keywords?: string[];
  url?: string | null;
}

export interface SpotlightConfig {
  shortcut: string;
  close_on_escape: boolean;
  prevent_default: boolean;
}

export interface SpotlightUIConfig {
  dark_mode: boolean;
  backdrop_blur: boolean;
  placeholder: string;
  max_height: string;
}

export interface SpotlightSharedProps {
  commands: SpotlightCommandPayload[];
  config: SpotlightConfig;
  ui: SpotlightUIConfig;
}

export interface ModelSearchResult {
  id: string;
  title: string;
  subtitle?: string | null;
  avatar?: string | null;
  icon?: string | null;
  group: string;
  model_key: string | number;
  model_class: string;
}
