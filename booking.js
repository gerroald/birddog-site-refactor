/**
 * Bird Dog Moving - Booking Module
 * Self-contained booking system with day picker, time suggestions, and GBP integration
 */

// ========================================
// CONFIGURATION
// ========================================

const CONFIG = {
  // Google Business Profile booking URL - UPDATE THIS WITH YOUR ACTUAL GBP BOOKING LINK
  gbpBookingUrl: 'https://www.google.com/maps/search/?api=1&query=Bird+Dog+Moving+OKC',

  // Business hours (24-hour format)
  businessHours: {
    start: 8,  // 8 AM
    end: 18    // 6 PM
  },

  // Time slot interval in minutes
  slotInterval: 60,

  // Days to show in calendar (from today)
  daysAhead: 60,

  // Minimum days notice required
  minDaysNotice: 2,

  // Ideal time suggestions by day of week
  // 0 = Sunday, 1 = Monday, etc.
  idealTimes: {
    weekday: ['08:00', '09:00', '14:00'], // Morning and early afternoon for weekdays
    weekend: ['10:00', '11:00', '13:00']  // Mid-morning and early afternoon for weekends
  }
};

// ========================================
// STATE MANAGEMENT
// ========================================

const bookingState = {
  currentDate: new Date(),
  selectedDate: null,
  selectedTime: null,
  currentStep: 'date' // 'date', 'time', 'confirm', 'success'
};

// ========================================
// UTILITY FUNCTIONS
// ========================================

/**
 * Format date to readable string
 */
function formatDate(date, format = 'long') {
  const options = format === 'long'
    ? { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }
    : { month: 'short', day: 'numeric', year: 'numeric' };

  return date.toLocaleDateString('en-US', options);
}

/**
 * Format time to 12-hour format
 */
function formatTime(timeString) {
  const [hours, minutes] = timeString.split(':');
  const hour = parseInt(hours);
  const period = hour >= 12 ? 'PM' : 'AM';
  const hour12 = hour === 0 ? 12 : hour > 12 ? hour - 12 : hour;

  return `${hour12}:${minutes} ${period}`;
}

/**
 * Get time period label
 */
function getTimePeriod(timeString) {
  const hour = parseInt(timeString.split(':')[0]);

  if (hour < 12) return 'Morning';
  if (hour < 17) return 'Afternoon';
  return 'Evening';
}

/**
 * Check if date is disabled (past or too close)
 */
function isDateDisabled(date) {
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  const minDate = new Date(today);
  minDate.setDate(minDate.getDate() + CONFIG.minDaysNotice);

  const checkDate = new Date(date);
  checkDate.setHours(0, 0, 0, 0);

  return checkDate < minDate;
}

/**
 * Check if date is today
 */
function isToday(date) {
  const today = new Date();
  return date.getDate() === today.getDate() &&
         date.getMonth() === today.getMonth() &&
         date.getFullYear() === today.getFullYear();
}

/**
 * Check if date is weekend
 */
function isWeekend(date) {
  const day = date.getDay();
  return day === 0 || day === 6;
}

/**
 * Generate time slots for a given date
 */
function generateTimeSlots(date) {
  const slots = [];
  const { start, end } = CONFIG.businessHours;

  for (let hour = start; hour < end; hour++) {
    for (let minute = 0; minute < 60; minute += CONFIG.slotInterval) {
      const timeString = `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`;
      slots.push(timeString);
    }
  }

  return slots;
}

/**
 * Check if time is ideal for the given date
 */
function isIdealTime(date, timeString) {
  const weekend = isWeekend(date);
  const idealList = weekend ? CONFIG.idealTimes.weekend : CONFIG.idealTimes.weekday;

  return idealList.includes(timeString);
}

/**
 * Check if date has ideal times
 */
function hasIdealTimes(date) {
  const timeSlots = generateTimeSlots(date);
  return timeSlots.some(time => isIdealTime(date, time));
}

// ========================================
// CALENDAR FUNCTIONS
// ========================================

/**
 * Render calendar for current month
 */
function renderCalendar() {
  const calendar = document.getElementById('calendar');
  const monthLabel = document.getElementById('currentMonth');

  // Clear calendar
  calendar.innerHTML = '';

  // Update month label
  const monthName = bookingState.currentDate.toLocaleDateString('en-US', {
    month: 'long',
    year: 'numeric'
  });
  monthLabel.textContent = monthName;

  // Add day headers
  const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  dayHeaders.forEach(day => {
    const header = document.createElement('div');
    header.className = 'calendar-day-header';
    header.textContent = day;
    calendar.appendChild(header);
  });

  // Get first day of month and number of days
  const year = bookingState.currentDate.getFullYear();
  const month = bookingState.currentDate.getMonth();
  const firstDay = new Date(year, month, 1).getDay();
  const daysInMonth = new Date(year, month + 1, 0).getDate();

  // Add empty cells for days before month starts
  for (let i = 0; i < firstDay; i++) {
    const emptyDay = document.createElement('div');
    emptyDay.className = 'calendar-day empty';
    calendar.appendChild(emptyDay);
  }

  // Add days
  for (let day = 1; day <= daysInMonth; day++) {
    const date = new Date(year, month, day);
    const dayElement = document.createElement('button');
    dayElement.type = 'button';
    dayElement.className = 'calendar-day';
    dayElement.textContent = day;
    dayElement.dataset.date = date.toISOString();

    // Check if disabled
    if (isDateDisabled(date)) {
      dayElement.classList.add('disabled');
      dayElement.disabled = true;
    } else {
      // Add click handler
      dayElement.addEventListener('click', () => selectDate(date));

      // Check if today
      if (isToday(date)) {
        dayElement.classList.add('today');
      }

      // Check if has ideal times
      if (hasIdealTimes(date)) {
        dayElement.classList.add('ideal');
      }

      // Check if selected
      if (bookingState.selectedDate &&
          date.toDateString() === bookingState.selectedDate.toDateString()) {
        dayElement.classList.add('selected');
      }
    }

    calendar.appendChild(dayElement);
  }
}

/**
 * Navigate to previous month
 */
function previousMonth() {
  bookingState.currentDate.setMonth(bookingState.currentDate.getMonth() - 1);
  renderCalendar();
}

/**
 * Navigate to next month
 */
function nextMonth() {
  bookingState.currentDate.setMonth(bookingState.currentDate.getMonth() + 1);
  renderCalendar();
}

/**
 * Select a date
 */
function selectDate(date) {
  bookingState.selectedDate = date;
  bookingState.selectedTime = null; // Reset time selection
  renderCalendar();
  showTimeSelection();
}

// ========================================
// TIME SELECTION FUNCTIONS
// ========================================

/**
 * Show time selection step
 */
function showTimeSelection() {
  // Hide date step, show time step
  document.getElementById('step-date').style.display = 'none';
  document.getElementById('step-time').style.display = 'block';

  // Update selected date display
  const dateDisplay = document.getElementById('selectedDateDisplay');
  dateDisplay.textContent = `Selected Date: ${formatDate(bookingState.selectedDate)}`;

  // Render time slots
  renderTimeSlots();

  bookingState.currentStep = 'time';
}

/**
 * Render time slots
 */
function renderTimeSlots() {
  const timeGrid = document.getElementById('timeGrid');
  timeGrid.innerHTML = '';

  const slots = generateTimeSlots(bookingState.selectedDate);

  slots.forEach(timeString => {
    const slot = document.createElement('button');
    slot.type = 'button';
    slot.className = 'time-slot';

    // Check if ideal
    if (isIdealTime(bookingState.selectedDate, timeString)) {
      slot.classList.add('ideal');
    }

    // Check if selected
    if (bookingState.selectedTime === timeString) {
      slot.classList.add('selected');
    }

    // Create slot content
    const timeLabel = document.createElement('div');
    timeLabel.className = 'time-label';
    timeLabel.textContent = formatTime(timeString);

    const timePeriod = document.createElement('div');
    timePeriod.className = 'time-period';
    timePeriod.textContent = getTimePeriod(timeString);

    slot.appendChild(timeLabel);
    slot.appendChild(timePeriod);

    // Add click handler
    slot.addEventListener('click', () => selectTime(timeString));

    timeGrid.appendChild(slot);
  });
}

/**
 * Select a time
 */
function selectTime(timeString) {
  bookingState.selectedTime = timeString;
  renderTimeSlots();

  // Auto-advance to confirmation after short delay
  setTimeout(() => {
    showConfirmation();
  }, 300);
}

/**
 * Go back to date selection
 */
function backToDate() {
  document.getElementById('step-time').style.display = 'none';
  document.getElementById('step-date').style.display = 'block';
  bookingState.currentStep = 'date';
}

// ========================================
// CONFIRMATION FUNCTIONS
// ========================================

/**
 * Show confirmation step
 */
function showConfirmation() {
  // Hide time step, show confirm step
  document.getElementById('step-time').style.display = 'none';
  document.getElementById('step-confirm').style.display = 'block';

  // Update confirmation details
  document.getElementById('confirmDate').textContent = formatDate(bookingState.selectedDate);
  document.getElementById('confirmTime').textContent = formatTime(bookingState.selectedTime);

  bookingState.currentStep = 'confirm';
}

/**
 * Go back to time selection
 */
function backToTime() {
  document.getElementById('step-confirm').style.display = 'none';
  document.getElementById('step-time').style.display = 'block';
  bookingState.currentStep = 'time';
}

/**
 * Submit booking
 */
function submitBooking() {
  // Show success step
  document.getElementById('step-confirm').style.display = 'none';
  document.getElementById('step-success').style.display = 'block';

  // Update success details
  document.getElementById('successDate').textContent = formatDate(bookingState.selectedDate);
  document.getElementById('successTime').textContent = formatTime(bookingState.selectedTime);

  bookingState.currentStep = 'success';

  // Construct GBP booking URL with parameters
  const gbpUrl = constructGBPUrl();

  // Redirect to GBP after 3 seconds
  setTimeout(() => {
    window.open(gbpUrl, '_blank');
  }, 3000);
}

/**
 * Construct Google Business Profile booking URL
 */
function constructGBPUrl() {
  // Format date as YYYY-MM-DD
  const dateStr = bookingState.selectedDate.toISOString().split('T')[0];

  // Create URL with date and time as query parameters
  // Note: GBP URL structure may vary - adjust as needed for your specific GBP setup
  const url = new URL(CONFIG.gbpBookingUrl);
  url.searchParams.append('booking_date', dateStr);
  url.searchParams.append('booking_time', bookingState.selectedTime);

  return url.toString();
}

/**
 * Start over - reset to date selection
 */
function startOver() {
  // Reset state
  bookingState.selectedDate = null;
  bookingState.selectedTime = null;
  bookingState.currentStep = 'date';

  // Hide success, show date
  document.getElementById('step-success').style.display = 'none';
  document.getElementById('step-date').style.display = 'block';

  // Re-render calendar
  renderCalendar();
}

// ========================================
// INITIALIZATION
// ========================================

/**
 * Initialize booking module
 */
function init() {
  // Render initial calendar
  renderCalendar();

  // Set up event listeners
  document.getElementById('prevMonth').addEventListener('click', previousMonth);
  document.getElementById('nextMonth').addEventListener('click', nextMonth);
  document.getElementById('backToDate').addEventListener('click', backToDate);
  document.getElementById('backToTime').addEventListener('click', backToTime);
  document.getElementById('submitBooking').addEventListener('click', submitBooking);
  document.getElementById('startOver').addEventListener('click', startOver);

  console.log('Bird Dog Moving Booking Module initialized');
  console.log('Configuration:', CONFIG);
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}

// ========================================
// EXPORT FOR TESTING (optional)
// ========================================

// Expose functions for testing/debugging (can be removed in production)
window.BookingModule = {
  config: CONFIG,
  state: bookingState,
  formatDate,
  formatTime,
  isDateDisabled,
  generateTimeSlots,
  isIdealTime
};
