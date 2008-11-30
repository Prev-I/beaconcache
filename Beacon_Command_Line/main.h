#include <stdlib.h>
#include <iostream>
#include <string>
#include <cstring>
#include <stdio.h>
#include <string.h>
#include <cctype>
#define VERSION "0.0.1"

using namespace std;

extern bool setup;
string capture();
void welcome();
void wrap(string line);
void wrap_exact(string line, int tabs, int newline);
void lookup_command();
void run_setup();
void run_prestart();
