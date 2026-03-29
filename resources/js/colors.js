// resources/js/colors.js
export function getButtonColor(color) {
  switch (color) {
    case 'primary':
      return 'bg-blue-500 text-white hover:bg-blue-600'
    case 'success':
      return 'bg-green-500 text-white hover:bg-green-600'
    case 'danger':
      return 'bg-red-500 text-white hover:bg-red-600'
    case 'warning':
      return 'bg-yellow-400 text-black hover:bg-yellow-500'
    default:
      return 'bg-gray-200 text-black hover:bg-gray-300'
  }
}
