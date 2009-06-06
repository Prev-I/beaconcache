#include "main.h"
#include "file_system.h"

ReadFile::ReadFile(std::string filename)
{
	success = false;
    file_observed = new std::ifstream(filename.c_str(), std::ifstream::in);
	success = (file_observed->good() && file_observed->is_open());
}
bool ReadFile::GetLines()
{
	char temp_string[1024];
	unsigned long int index  = 0;
	data_map.clear();
	if (success)
	{
		while (file_observed->good() && !file_observed->eof())
		{
			file_observed->getline(&temp_string[0], 1024, '\n');
			data_map[index] = trim(temp_string);
			data_content.append(data_map[index]);
			index++;
		}
	}
	return success;
}
bool ReadFile::GetData()
{
	char temp_string;
    data_content.clear();
	if (success)
	{
		while (file_observed->good() && !file_observed->eof())
		{
			file_observed->get(temp_string);
			if (file_observed->good() && !file_observed->eof())
			{
                 data_content += temp_string;
            }
		}
	}
	return success;
}
