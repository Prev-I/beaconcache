#include <stdlib.h>
#include <iostream>
#include <string>
#include <cstring>
#define VERSION "0.0.1"

using namespace std;

void welcome();
string capture(string capture);
bool check_phrase(string capture);
void wrap(string line);
bool lookup_command(string line, bool condition, string list[]);
