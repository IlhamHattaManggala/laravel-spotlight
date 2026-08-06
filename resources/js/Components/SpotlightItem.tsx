import React from 'react';

interface SpotlightItemProps {
  title: string;
  description?: string | null;
  subtitle?: string | null;
  icon?: string | null;
  avatar?: string | null;
  isSelected: boolean;
  onClick: () => void;
  onMouseEnter: () => void;
}

export const SpotlightItem: React.FC<SpotlightItemProps> = ({
  title,
  description,
  subtitle,
  avatar,
  isSelected,
  onClick,
  onMouseEnter,
}) => {
  return (
    <div
      onClick={onClick}
      onMouseEnter={onMouseEnter}
      className={`group flex items-center justify-between px-3 py-2.5 rounded-lg cursor-pointer transition-colors duration-150 ${
        isSelected
          ? 'bg-blue-600 text-white dark:bg-blue-600 dark:text-white'
          : 'text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800'
      }`}
    >
      <div className="flex items-center space-x-3 min-w-0">
        {avatar ? (
          <img src={avatar} alt={title} className="w-6 h-6 rounded-full object-cover shrink-0" />
        ) : (
          <svg
            className={`w-5 h-5 shrink-0 ${isSelected ? 'text-white' : 'text-gray-400 dark:text-gray-500'}`}
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
        )}
        <div className="truncate">
          <div className="text-sm font-medium leading-none truncate">{title}</div>
          {(description || subtitle) && (
            <div
              className={`text-xs mt-1 truncate ${
                isSelected ? 'text-blue-100' : 'text-gray-500 dark:text-gray-400'
              }`}
            >
              {description || subtitle}
            </div>
          )}
        </div>
      </div>

      <div className="flex items-center space-x-1 shrink-0 ml-2">
        <kbd
          className={`text-[10px] font-semibold px-1.5 py-0.5 rounded border ${
            isSelected
              ? 'bg-blue-700 text-blue-100 border-blue-500'
              : 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-500 border-gray-200 dark:border-gray-700'
          }`}
        >
          ↵ Enter
        </kbd>
      </div>
    </div>
  );
};
