#include "main.h"
void welcome()
{
     cout << "Welcome to Beacon Cache " << VERSION  << "!\r\n\r\n";
     wrap("Type help for command-line information.\r\n\r\n\r\n");
}
string capture()
{
       string captured;
       cin >> captured;
       return captured;       
}
void wrap(string line)
{
       cout << "\t" + line + "\r\n";
}
void wrap_exact(string line, int tabs, int newline)
{
     string tab_it;
     string new_it;
     for (int start = 0; start < tabs; start++)
     {
         tab_it += "\t";
     }
     for (int start2 = 0; start2 < newline; start2++)
     {
         new_it += "\r\n";
     }
     cout << tab_it + line + new_it;
}
void lookup_command()
{
     string input = capture();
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
         wrap_exact("setup", 2, 1);
         wrap_exact("run", 2, 1);
         wrap_exact("credits", 2, 1);
         wrap_exact("exit / quit", 2, 1);
     }
     else if (stricmp(input.c_str(), "exit") == 0 || stricmp(input.c_str(), "quit") == 0) 
     {
          abort();
     }
     else
     {
       wrap("ERROR: Undefined command \"" + input + "\" entered.");
     }
     cout << "\r\n";
}
