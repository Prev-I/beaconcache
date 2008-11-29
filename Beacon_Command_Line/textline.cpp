#include "main.h"
void welcome()
{
     cout << "Welcome to Beacon Cache " << VERSION  << "!\r\n\r\n";
     wrap("Type help for command-line information.\r\n\r\n\r\n");
}
string capture(string captured)
{
       cin >> captured;
       return captured;       
}
bool check_phrase(string input)
{
     bool condition = false;
     condition = lookup_command(input, condition);
     return condition;
}
void wrap(string line)
{
       cout << "\t" + line + "\r\n";
}
bool lookup_command(string input, bool condition)
{
     if (stricmp(input.c_str(), "credits") == 0) {
        wrap("Copyright 2008 - Beacon Cache UHC + GWC");
        wrap("By: Grant Galitz");
     }
     else if (stricmp(input.c_str(), "setup") == 0)
     {
          run_setup();
     }
     else if (stricmp(input.c_str(), "run") == 0)
     {
          run_prestart();
     }
     else if (stricmp(input.c_str(), "help") == 0) 
     {
         wrap("All available commands:");
         wrap("\tsetup");
         wrap("\trun");
         wrap("\tcredits");
         wrap("\texit / quit");
     }
     else if (stricmp(input.c_str(), "exit") == 0 || stricmp(input.c_str(), "quit") == 0) 
     {
        condition = true;
     }
     else
     {
       wrap("ERROR: Undefined command \"" + input + "\" entered");
     }
     cout << "\r\n";
     return condition;
}
