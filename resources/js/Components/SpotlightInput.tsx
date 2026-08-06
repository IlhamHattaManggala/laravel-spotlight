import React from 'react';

interface SpotlightInputProps {
  value: string;
  onChange: (value: string) => void;
  placeholder?: string;
  onKeyDown?: (event: React.KeyboardEvent<HTMLInputElement>) => void;
}

export const SpotlightInput: React.FC<SpotlightInputProps> = ({
  value,
  onChange,
  placeholder = 'Type a command or search...',
  onKeyDown,
}) => {
  return (
    <div className="relative flex items-center border-b border-gray-200 dark:border-gray-800 px-4 py-3">
      <svg
        className="w-5 h-5 text-gray-400 dark:text-gray-500 mr-3 shrink-0"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          strokeLinecap="round"
          strokeLinejoin="round"
          strokeWidth={2}
          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
        />
      </svg>
      <input
        type="text"
        className="w-full bg-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 text-base focus:outline-none border-none focus:ring-0 p-0"
        value={value}
        onChange={(e) => onChange(e.target.value)}
        placeholder={placeholder}
        onKeyDown={onKeyDown}
        autoFocus
      />
      <kbd className="hidden sm:inline-block text-xs font-semibold text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-800 px-2 py-0.5 rounded border border-gray-200 dark:border-gray-700">
        ESC
      </kbd>
    </div>
  );
};
