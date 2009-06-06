#define NO_WARN

#include <stdlib.h>
#include <iostream>
#include <fstream>
#include <string>
#include <math.h>
#include <cstring>
#include <stdio.h>
#include <string.h>
#include <cctype>
#include <time.h>
#include <conio.h>
#include <sstream>
#include <map>
#define VERSION "0.0.1"
#define INVALID_MENU "ERROR: Beacon has generated an error."
#define INC_SECTION "NOTICE: Not implemented yet."
#define REVERT_MENU "...Reverting to main menu"
#define RETRY_INPUT "Retry input please: "
#define SETUP_DONE "Setup complete."

//UHC Setup:
#define HOSTS_IN "How many hosts to store?\t"
#define HOSTS_OUT "How many hosts to output?\t"
#define HOSTS_EXPIRE "At what age (in hours) shall a host be deleted?\t"
#define INPUT_LENGTH_INVALID "Input length invalid."
#define INPUT_VALUE_INVALID "Input value invalid."

//Global Function Prototypes:
std::string trim(std::string unfiltered);
//Template, in case I might need to reuse this function on anything other than us_int.
template<typename int_type>
std::string NumberToString(int_type int_value)
{
// use #define NO_WARN for now, as this safety check is not necessary, as us_int is the only type being passed for now....
#ifndef NO_WARN
	if (int_value >= 0 && int_value <= 32766)
	{
#endif
		char string_value[(sizeof(int_type) * 8) + 1];
		return std::string(itoa((int)int_value, string_value, 10));
#ifndef NO_WARN
    }
#endif
	return std::string("");
}
